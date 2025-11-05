<?php

namespace App\Http\Controllers\Sale\Firm;

use App\Datatables\Sale\Firm\FirmContractAdditionAnnexDatatable;
use App\Datatables\Sale\Firm\FirmContractDatatable;
use App\ExcelExports\FirmContractExportExcel;
use App\Helpers\NotificationHelper;
use App\Http\Requests\Sale\Firm\AdditionAnnex\FirmContractAdditionAnnexStoreRequest;
use App\Http\Requests\Sale\Firm\AdditionAnnex\FirmContractAdditionAnnexUpdateRequest;
use App\Http\Requests\Sale\Firm\Contract\FirmContractApproveRequest;
use App\Http\Traits\ResponseTrait;
use App\Jobs\FirmContractExportMailJob;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\PrintTemplate;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\ContractApproveHistory;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Services\PrintTemplate\FirmContractPrint;
use App\Services\Sale\ContractApproveHistoryService;
use App\Services\Sale\Firm\Contract\FirmContractService;
use App\Services\Sale\Firm\Contract\FirmSupportAccountingService;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class FirmContractAdditionAnnexesController
{
    use ResponseTrait;

    protected $view = 'sale.firm.addition_annexes';
    protected $route = 'firmContractAdditionAnnexes';

    /**
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $type = $request->type ?: 'index';
        // $templates = ReportTemplate::printAcceptanceDeliveryTemplates();
        $templates = PrintTemplate::printAcceptanceDeliveryTemplates();
        $contract_type = $request->get('contract_type', FirmContract::PL_BO_SUNG);
        return view($this->view . '.index', compact(['type', 'contract_type', 'templates']));
    }

    /**
     * @param Request $request
     * @param FirmContractAdditionAnnexDatatable $firmContractAdditionAnnexDatatable
     * @return mixed
     */
    public function searchData(Request $request, FirmContractAdditionAnnexDatatable $firmContractAdditionAnnexDatatable)
    {
        return $firmContractAdditionAnnexDatatable->dataTable($request);
    }

    /**
     * @param Request $request
     * @param FirmContractService $firmContractService
     * @return Application|Factory|View
     */
    public function create(Request $request, FirmContractService $firmContractService)
    {
        $parent_contract = $firmContractService->getDataForAdditionAnnex($request->get('firm_contract_id'));
        $contract_type = $request->get('contract_type', FirmContract::HOP_DONG);
        $title = FirmContract::TITLE[$contract_type];
        if ($contract_type == FirmContract::HOP_DONG_DU_AN) {
            $quotation_type = FirmQuotation::BG_DU_AN;
            $contract_type = FirmContract::HDDA_PLBS;
        } elseif ($contract_type == FirmContract::HOP_DONG_NGUYEN_TAC) {
            $quotation_type = FirmQuotation::BG_HD_NGUYEN_TAC;
            $contract_type = FirmContract::HDNT_PLBS;
        } else {
            $quotation_type = FirmQuotation::BG_HANG;
            $contract_type = FirmContract::PL_BO_SUNG;
        }
        if (!$parent_contract) return view('not_found');
        list($templates, $old_templates, $accounts, $provinces) = $firmContractService->prepareDataForCreate($parent_contract);
        $annex = 1;

        return view($this->view . ($contract_type == FirmContract::HDNT_PLBS ? '.principle' : '') .'.create', compact([
            'parent_contract',
            'templates',
            'old_templates',
            'accounts',
            'provinces',
            'title',
            'contract_type',
            'quotation_type',
            'annex'
        ]));
    }

    /**
     * @param FirmContractAdditionAnnexStoreRequest $request
     * @param FirmContractService $firmContractService
     * @return JsonResponse
     */
    public function store(FirmContractAdditionAnnexStoreRequest $request, FirmContractService $firmContractService): JsonResponse
    {
        list($isInvalid, $message) = $firmContractService->validateDifferencePrice($request);
        if ($isInvalid) {
            return $this->responseErrors($message);
        }

        $storeValues = $request->only([
            'type',
            'parent_contract_id',
            'firm_quotation_id',
            'code',
            'note',
            'status',

            'signer_id',
            'signer_role_id',

            'template',
            'template_print_product',

            'total_product_discount',
            // vận chuyển
            'delivery_extra',
            'delivery_discount_percent',
            'delivery_discount',

            'vat_extra_cost_percent',
            'vat_extra_cost',

            'market_costs',
            'tabs',
            'groups',
            'revenue_costs',
            'costs',
            'contract_process_payments',
            'total_before_adjustment',
            'combo_categories'

        ]);

        DB::beginTransaction();
        try {
            /** @var FirmQuotation $quotation */
            $quotation = FirmQuotation::query()->where('id', $storeValues['firm_quotation_id'])->firstOrFail();
            if (!$quotation->canCreateContract()) {
                return $this->responseErrors('Báo giá đã chọn không hợp lệ');
            }

            $firmContractService->store($storeValues, $quotation, false);
            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param FirmContractService $firmContractService
     * @param $id
     * @return Application|Factory|View
     */
    public function show(FirmContractService $firmContractService, $id)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canView()) {
            return view('not_found');
        }
        $parent_contract = $firmContractService->getDataForAdditionAnnex($firm_contract->parent_contract_id);
        list($templates, $old_templates, $accounts, $provinces) = $firmContractService->prepareDataForCreate($firm_contract);
        $data = $firmContractService->getDataForShow($firm_contract->id);
        $firm_quotation = $firm_contract->firm_quotation;
        $contract_type = $firm_contract->type;
        return view(
            $this->view . ($firm_contract->type == FirmContract::HDNT_PLBS ? '.principle' : '') . '.show',
            compact(['templates', 'old_templates', 'accounts', 'data', 'firm_quotation', 'provinces', 'parent_contract', 'firm_contract', 'contract_type'])
        );
    }

    /**
     * @param FirmContractService $firmContractService
     * @param $id
     * @return Application|Factory|View
     */
    public function edit(FirmContractService $firmContractService, $id)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canEdit()) {
            return view('not_found');
        }
        $parent_contract = $firmContractService->getDataForAdditionAnnex($firm_contract->parent_contract_id);
        list($templates, $old_templates, $accounts, $provinces) = $firmContractService->prepareDataForCreate($firm_contract);
        $data = $firmContractService->getDataForEdit($firm_contract->id);
        $firm_quotation = $firm_contract->firm_quotation;
        $contract_type = $firm_contract->type;
        if ($contract_type == FirmContract::HOP_DONG_DU_AN) {
            $quotation_type = FirmQuotation::BG_DU_AN;
        } elseif ($contract_type == FirmContract::HOP_DONG_NGUYEN_TAC) {
            $quotation_type = FirmQuotation::BG_HD_NGUYEN_TAC;
        } else {
            $quotation_type = FirmQuotation::BG_HANG;
        }
        $annex = 1;
        return view(
            $this->view . ($contract_type == FirmContract::HDNT_PLBS ? '.principle' : '') . '.edit',
            compact(['templates', 'old_templates', 'accounts', 'data', 'firm_quotation', 'provinces', 'parent_contract', 'contract_type', 'quotation_type', 'annex'])
        );
    }

    /**
     * @param $id
     * @param FirmContractAdditionAnnexUpdateRequest $request
     * @param FirmContractService $firmContractService
     * @return Application|Factory|JsonResponse|View
     */
    public function update($id, FirmContractAdditionAnnexUpdateRequest $request, FirmContractService $firmContractService)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canEdit()) {
            return view('not_found');
        }

        $storeValues = $request->only([
            'firm_quotation_id',
            'note',
            'status',

            'template',
            'template_print_product',

            'total_product_discount',
            // vận chuyển
            'delivery_extra',
            'delivery_discount_percent',
            'delivery_discount',

            'vat_extra_cost_percent',
            'vat_extra_cost',

            'market_costs',
            'tabs',
            'groups',
            'revenue_costs',
            'costs',
            'contract_process_payments',
            'combo_categories'

        ]);

        DB::beginTransaction();
        try {
            $quotation = FirmQuotation::query()->where('id', $storeValues['firm_quotation_id'])->firstOrFail();
            $firmContractService->update($firm_contract, $storeValues, $quotation);
            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param FirmSupportAccountingService $firmSupportAccountingService
     * @param $id
     * @return Application|Factory|View
     */
    public function supportAccounting(FirmSupportAccountingService $firmSupportAccountingService, $id)
    {
        /** @var FirmContract $contract */
        $contract = FirmContract::query()->with('customer')->findOrFail($id);

        if (!$contract->canView()) {
            return view('not_found');
        }
        $support_accounting = $firmSupportAccountingService->getAccountingInfo($contract);
        $contract->getLogApproves($contract->id, FirmContract::class);
        if ($contract->type == FirmContract::HDDA_PLBS) {
            $title = 'Phân tích giá';
        } else {
            $title = 'Hỗ trợ hạch toán';
        }
        $support_accounting['type'] = $contract->type;
        return view($this->view . '.support-accounting', compact(['contract', 'support_accounting', 'title']));
    }

    /**
     * @param $id
     * @param FirmContractApproveRequest $request
     * @param FirmSupportAccountingService $firmSupportAccountingService
     * @param FirmContractService $firmContractService
     * @return JsonResponse
     */
    public function approve(
        $id,
        FirmContractApproveRequest $request,
        FirmSupportAccountingService $firmSupportAccountingService,
        FirmContractService $firmContractService
    ): JsonResponse
    {
        /** @var FirmContract $contract */
        $contract = FirmContract::query()->findOrFail($id);
        if (!$contract->canApprove()) {
            return $this->responseErrors('Bạn không có quyền duyệt hiệu lực phụ lục bổ sung hợp đồng hãng này!');
        }
        $data = $request->only([
            'source_of_capital',
            'discount_tndn_percent',
            'redundancy_cost',
            'department_main',
            'departments_support',
            'total_contract_execution_costs',
            'contract_execution_costs',
            'bonus_contract_before_vat'
        ]);

        DB::beginTransaction();
        try {
            $current_user = auth()->user();
            if ($request->approver_id) {
                $contract->approver_id = $request->approver_id;
                ContractApproveHistoryService::saveLogApprove($contract->id, FirmContract::class, $request->note,
                    ContractApproveHistory::CHUYEN_DUYET);
            } else {
                $contract->status = $request->status ? FirmContract::CO_HIEU_LUC : FirmContract::TU_CHOI;

                if ($contract->approver_id) {
                    $url = route("firmContract.show", $contract->id, false);
                    if ($contract->status == FirmContract::CO_HIEU_LUC) {
                        $content = 'Phụ lục bổ sung '.$contract->code.' của '.$contract->employee_create->fullname.' đã được '.$current_user->fullname . " phê duyệt.";
                    } else {
                        $content = 'Phụ lục bổ sung '.$contract->code.' của '.$contract->employee_create->fullname.' đã được '.$current_user->fullname . " không duyệt.";
                    }
                    $approver_ids = EmployeeManageDepartment::query()
                        ->where('department_id', $contract->department_id)
                        ->pluck('employee_id')
                        ->toArray();
                    foreach ($approver_ids as $approver_id) {
                        NotificationHelper::sendNotify($approver_id, $url, $content);
                    }
                }

                $contract->approved_time = Carbon::now();
                $contract->approver_id = $current_user->id;

                if ($contract->status == FirmContract::CO_HIEU_LUC && $firmContractService->overMaxExtraPricePercent($contract, $current_user->id)) {
                    return $this->responseErrors("Phụ lục bổ sung hợp đồng hãng vượt quá hạn mức Doanh số vượt trội. Vui lòng chuyển duyệt BGD");
                }
            }

            if ($contract->status == FirmContract::CO_HIEU_LUC || $contract->status == FirmContract::CHO_DUYET) {
                $contract_ = clone $contract;
                $firmSupportAccountingService->calculate($contract_, $data,
                    $contract->status == FirmContract::CO_HIEU_LUC);
            } else {
                $contract->approver_id = null;
                $contract->support_accounting()->update(['status' => 0]);
                $contract->save();
            }
            $contract->save();

            if ($contract->status == FirmContract::CO_HIEU_LUC) {
                $url = route($this->route . ".show", $contract->id, false);
                $content = $current_user->fullname . " đã duyệt hiệu lực phụ lục bổ sung hợp đồng hãng của bạn.";
            } elseif ($contract->status == FirmContract::CHO_DUYET) {
                $url = route($this->route . ".supportAccounting", $contract->id, false);
                $content = "Bạn có một phụ lục bổ sung hợp đồng hãng cần duyệt hiệu lực từ " . $current_user->fullname;
            } else {
                $url = route($this->route . ".edit", $contract->id, false);
                $content = $current_user->fullname . " không duyệt hiệu lực phụ lục bổ sung hợp đồng hãng của bạn.";
            }
            NotificationHelper::sendNotify($request->approver_id ?: $contract->created_by, $url, $content);
            DB::commit();
            return $this->responseSuccess('Duyệt hỗ trợ hạch toán thành công');
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param $id
     * @return RedirectResponse
     */
    public function delete($id): RedirectResponse
    {
        /** @var FirmContract $contract */
        $contract = FirmContract::findOrFail($id);
        if (!$contract->canDelete()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route($this->view . '.index')->with($message);
        }

        $contract->removeFromDB();

        $message = array(
            "message" => "Xóa phụ lục bổ sung hợp đồng hãng thành công!",
            "alert-type" => "success"
        );
        return redirect()->route($this->route . '.index')->with($message);
    }

    public function printAcceptanceDeliveryReport(Request $request, $id)
    {
        $firm_contract = FirmContract::with([
            'tabs' => function ($q) {
                $q->with([
                    'products' => function ($q) {
                        $q->select(['*', 'product_attributes as attribute_products', 'root_quantity as quantity']);
                    }
                ]);
            },
            'groups' => function ($q) {
                $q->with([
                    'products' => function ($q) {
                        $q->select(['*', 'product_attributes as attribute_products']);
                    }
                ]);
            },
            'costs',
            'revenue_costs',
            'payments',
            'customer' => function ($q) {
                $q->with([
                    'deputies' => function ($query) {
                        $query->select(['name', 'role', 'id', 'customer_id']);
                    }
                ]);
            },
            'signer' => function ($q) {
                $q->with([
                    'info' => function ($query) {
                        $query->select(['fullname', 'id']);
                    }
                ])
                    ->with([
                        'roles' => function ($query) {
                            $query->select(['id', 'display_name'])->where('company_id',
                                auth()->user()->info->company_id);
                        }
                    ]);
            },
            'final_products',
            'decrease_annexes' => function ($q) {
                $q->select([
                    'id',
                    'code',
                    'parent_contract_id'
                ])->whereNotIn('status', [FirmContract::TU_CHOI, FirmContract::HUY, FirmContract::DANG_TAO]);
            },
            'addition_annexes' => function ($q) {
                $q->select([
                    'id',
                    'code',
                    'parent_contract_id'
                ])->whereNotIn('status', [FirmContract::TU_CHOI, FirmContract::HUY, FirmContract::DANG_TAO]);
            },
            'employee_create.info',
            'combo_categories' => function ($qc) {
                $qc->with([
                    'combo_campaigns' => function ($q) {
                        $q->with([
                            'calculated_combo' => function ($q1) {
                                $q1->with([
                                    'options' => function ($q3) {
                                        $q3->with([
                                            'products' => function ($q4) {
                                                $q4->with([
                                                    'product' => function ($q5) {
                                                        $q5->with([
                                                            'brand' => function ($q6) {
                                                                $q6->select(['id', 'name']);
                                                            }
                                                        ])->select(['id', 'brand_id', 'avatar']);
                                                    },
                                                ]);
                                            }
                                        ]);
                                    }
                                ]);
                            },
                            'products'
                        ]);
                    }
                ]);
            }
        ])
        ->findOrFail($id);
        if (!$firm_contract->canView()) {
            return view('not_found');
        }
        $servicePrint = new FirmContractPrint();
        $template = $servicePrint->getAcceptanceAnnexesDeliveryTemplate($request, $firm_contract);

        return view('print', compact('template'));
    }

    public function exportList(Request $request) {
        $objects = FirmContractDatatable::searchByFilter($request)->get();

        if (count($objects) < 3000) {
            $printService = new FirmContractService();
            $result = $printService->getDataForExport($objects, $request);
            $title = '';
            if($request->contract_type == FirmContract::PL_BO_SUNG) {
                $title = 'danh_sach_phu_luc_bo_sung_hop_dong_ban_vat_tu_hang_hoa_thiet_bi.xlsx';
            } else if($request->contract_type == FirmContract::HDDA_PLBS) {
                $title = 'danh_sach_phu_luc_bo_sung_hop_dong_du_an.xlsx';
            } else if($request->contract_type == FirmContract::HDNT_PLBS) {
                $title = 'danh_sach_phu_luc_bo_sung_hop_dong_nguyen_tac.xlsx';
            }
            return (new FirmContractExportExcel())
                ->forData($result)
                ->download($title);
        } else {
            $user = auth()->user();
            FirmContractExportMailJob::dispatch($user, $objects, $request);
            $message = array(
                "message" => "Danh sách phụ lục bổ sung hợp đồng bán vật tư, hàng hóa, thiết bị sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }
}

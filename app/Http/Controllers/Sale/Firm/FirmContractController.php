<?php

namespace App\Http\Controllers\Sale\Firm;

use App\Datatables\Sale\Firm\FirmContractDatatable;
use App\ExcelExports\FirmContractExportExcel;
use App\Helpers\CmcS3Helper;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\Firm\Contract\FirmContractApproveRequest;
use App\Http\Requests\Sale\Firm\Contract\FirmContractStoreRequest;
use App\Http\Requests\Sale\Firm\Contract\FirmContractUpdateRequest;
use App\Http\Traits\ResponseTrait;
use App\Jobs\FirmContractExportMailJob;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\PrintTemplate;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\AssemblyRequest;
use App\Model\Customers\AssignOtherRequest;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractItem;
use App\Model\Sale\ContractApproveHistory;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\Firm\Contract\FirmContractCost;
use App\Model\Sale\Firm\Contract\FirmContractTabProduct;
use App\Model\Sale\Firm\Quotation\FirmQuotation;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccounting;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccountingDepartment;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccountingDepartmentDetail;
use App\Model\Sale\Firm\SupportAccounting\FirmSupportAccountingEmployee;
use App\Model\Sale\ImplementEmployee;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\ProductExportRequest;
use App\Services\PrintTemplate\FirmContractPrint;
use App\Services\Sale\ContractApproveHistoryService;
use App\Services\Sale\Firm\Contract\FirmContractBorrowSellService;
use App\Services\Sale\Firm\Contract\FirmContractCostService;
use App\Services\Sale\Firm\Contract\FirmContractInterestService;
use App\Services\Sale\Firm\Contract\FirmContractProductExportService;
use App\Services\Sale\Firm\Contract\FirmContractService;
use App\Services\Sale\Firm\Contract\FirmSupportAccountingService;
use App\Services\Sale\Firm\Contract\PrintSupportAccountingService;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator as FacadesValidator;
use Illuminate\View\View;
use stdClass;
use Validator;
use Illuminate\Support\Facades\Response;
use Yajra\DataTables\DataTables;

class FirmContractController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.firm.contracts';
    protected $route = 'firmContract';

    /**
     * @return Application|Factory|View
     */
    public function index(Request $request)
    {
        $type = $request->get('type', 'index');
        $contract_type = $request->get('contract_type', FirmContract::HOP_DONG);
        // $templates = ReportTemplate::printAcceptanceDeliveryTemplates();
        $templates = PrintTemplate::printAcceptanceDeliveryTemplates();
        if ($contract_type == FirmContract::HOP_DONG_NGUYEN_TAC) {
            $create_link = route('principleContract.create');
        } elseif ($contract_type == FirmContract::DON_HANG_NGUYEN_TAC) {
            $create_link = route('principleOrder.create');
        } else {
            $create_link = route('firmContract.create');
        }

        return view($this->view . '.index', compact(['type', 'contract_type', 'templates', 'create_link']));
    }

    /**
     * @param Request $request
     * @param FirmContractDatatable $firmContractDatatable
     * @return mixed
     */
    public function searchData(Request $request, FirmContractDatatable $firmContractDatatable)
    {
        return $firmContractDatatable->dataTable($request);
    }

    /**
     * @param Request $request
     * @param FirmContractService $firmContractService
     * @return Application|Factory|View
     */
    public function create(Request $request, FirmContractService $firmContractService)
    {
        $contract_type = $request->get('contract_type', FirmContract::HOP_DONG);
        $quotation_type = $contract_type == FirmContract::HOP_DONG ? FirmQuotation::BG_HANG : FirmQuotation::BG_DU_AN;
        list($templates, $old_templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->prepareDataForCreate();
        return view($this->view . '.create', compact([
            'templates',
            'old_templates',
            'accounts',
            'provinces',
            'department_main',
            'departments_support',
            'contract_type',
            'quotation_type'
        ]));
    }

    /**
     * @param FirmContractStoreRequest $request
     * @param FirmContractService $firmContractService
     * @return JsonResponse
     */
    public function store(FirmContractStoreRequest $request, FirmContractService $firmContractService)
    {
        list($isInvalid, $message) = $firmContractService->validateDifferencePrice($request);
        if ($isInvalid) {
            return $this->responseErrors($message);
        }

        $storeValues = $request->only([
            'type',
            'firm_quotation_id',
            'is_market',
            'code_input',
            'note',
            'price_type',
            'status',
            'guarantee',
            'need_install',
            'has_invoice',
            'contract_type_print',

            'customer_id',
            'customer_name',
            'customer_type',
            'customer_address',
            'customer_mobile',
            'customer_fax',
            'customer_contact_name',
            'contact_address',
            'customer_contact_phone',

            'customer_deputy_id',
            'deputy_name',
            'deputy_role',

            'customer_account_id',
            'account_number',
            'account_name',
            'bank_name',
            'bank_branch',
            'bank_province_id',

            'identity_card_number',
            'identity_card_date',
            'identity_card_place',

            'signer_id',
            'signer_role_id',
            'company_account_id',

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
            'firm_contract_promotions',
            'combo_categories',
            'attachments'
        ]);

        DB::beginTransaction();
        try {
            /** @var FirmQuotation $quotation */
            $quotation = FirmQuotation::query()->where('id', $storeValues['firm_quotation_id'])->firstOrFail();
            if (!$quotation->canCreateContract()) {
                return $this->responseErrors('Báo giá đã chọn không hợp lệ');
            }
            // validate trùng nhân viên
            $invalid = false;
            $mess = '';
            list($invalid, $mess) = $firmContractService->validateEmployee($request);
            if ($invalid) {
                return $this->responseErrors($mess);
            }
            $firm_contract = $firmContractService->store($storeValues, $quotation);

            $rsl = $firm_contract->syncImplement($request, FirmContract::class);
            if ($rsl === false) {
                return $this->responseErrors("Tổng % hưởng phải đủ 100%", ["departments_support" => []]);
            }
            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollBack();
            if ($e->getCode() == 23000) {
                return $this->responseErrors('Số hợp đồng đã tồn tại.');
            }
            Log::error($e);
            return $this->responseErrors("Không thể tạo hợp đồng, vui lòng thử lại sau.");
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
        // if (!$firm_contract->canView()) {
        //     return view('not_found');
        // }
        if($firm_contract->type == FirmContract::DON_HANG_NGUYEN_TAC) {
            return redirect(route('principleOrder.show', $firm_contract->id));
        } elseif ($firm_contract->type == FirmContract::HOP_DONG_NGUYEN_TAC) {
            return redirect(route('principleContract.show', $firm_contract->id));
        } elseif ($firm_contract->type == FirmContract::PL_BO_SUNG || $firm_contract->type == FirmContract::HDNT_PLBS) {
            return redirect(route('firmContractAdditionAnnexes.show', $firm_contract->id));
        }
        list($templates, $old_templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->prepareDataForCreate($firm_contract);
        $data = $firmContractService->getDataForShow($firm_contract->id);
        $data['department_main'] = $department_main;
        $data['departments_support'] = $departments_support;

        $firm_quotation = $firm_contract->firm_quotation;
        $contract_type = $firm_contract->type;

        $firm_contract->getLogApproves($firm_contract->id, FirmContract::class);
        $data['log_approves'] = $firm_contract->log_approves;

        return view(
            $this->view . '.show',
            compact(['templates', 'old_templates', 'accounts', 'data', 'firm_quotation', 'provinces', 'firm_contract', 'contract_type'])
        );
    }

    /**
     * @param FirmContractService $firmContractService
     * @param $id
     * @return Application|Factory|JsonResponse|View
     */
    public function getExportSummary(FirmContractService $firmContractService, $id)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canView()) {
            return view('not_found');
        }
        return successResponse("", $firmContractService->getExportSummary($firm_contract));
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
//        if (!$firm_contract->canEdit()) {
//            return view('not_found');
//        }
        list($templates, $old_templates, $accounts, $provinces, $department_main, $departments_support) = $firmContractService->prepareDataForCreate($firm_contract);
        $data = $firmContractService->getDataForEdit($firm_contract->id);
        $data['department_main'] = $department_main;
        $data['departments_support'] = $departments_support;
        $firm_quotation = $firm_contract->firm_quotation;
        $contract_type = $firm_contract->type;
        $quotation_type = $contract_type == FirmContract::HOP_DONG ? FirmQuotation::BG_HANG : FirmQuotation::BG_DU_AN;

        $firm_contract->getLogApproves($firm_contract->id, FirmContract::class);
        $data['log_approves'] = $firm_contract->log_approves;

        return view(
            $this->view . '.edit',
            compact(['templates', 'old_templates', 'accounts', 'data', 'firm_quotation', 'provinces', 'firm_contract', 'contract_type', 'quotation_type'])
        );
    }

    /**
     * @param $id
     * @param FirmContractUpdateRequest $request
     * @param FirmContractService $firmContractService
     * @return Application|Factory|JsonResponse|View
     */
    public function update($id, FirmContractUpdateRequest $request, FirmContractService $firmContractService)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canEdit()) {
            return view('not_found');
        }

        list($isInvalid, $message) = $firmContractService->validateDifferencePrice($request);
        if ($isInvalid) {
            return $this->responseErrors($message);
        }

        if ($request->type == FirmContract::HOP_DONG_NGUYEN_TAC || $request->type == FirmContract::DON_HANG_NGUYEN_TAC) {
            list($isInvalid, $message) = $firmContractService->validateEmployeeAgent($request->customer_id);
            if ($isInvalid) {
                return $this->responseErrors($message);
            }
        }

        $invalid = false;
        $mess = '';
        list($invalid, $mess) = $firmContractService->validateEmployee($request);
        if ($invalid) {
            return $this->responseErrors($mess);
        }

        $storeValues = $request->only([
            'firm_quotation_id',
            'code_input',
            'is_market',
            'note',
            'price_type',
            'status',
            'guarantee',
            'need_install',
            'has_invoice',
            'contract_type_print',

            'customer_id',
            'customer_name',
            'customer_type',
            'customer_address',
            'customer_mobile',
            'customer_fax',
            'customer_contact_name',
            'contact_address',
            'customer_contact_phone',

            'customer_deputy_id',
            'deputy_name',
            'deputy_role',

            'customer_account_id',
            'account_number',
            'account_name',
            'bank_name',
            'bank_branch',
            'bank_province_id',

            'identity_card_number',
            'identity_card_date',
            'identity_card_place',

            'signer_id',
            'signer_role_id',
            'company_account_id',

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
            'firm_contract_promotions',
            'combo_campaigns',
            'attachments'
        ]);

        DB::beginTransaction();
        try {
            $quotation = FirmQuotation::query()->where('id', $storeValues['firm_quotation_id'])->firstOrFail();
            $firm_contract = $firmContractService->update($firm_contract, $storeValues, $quotation);

            $rsl = $firm_contract->syncImplement($request, FirmContract::class);
            if ($rsl === false) {
                return $this->responseErrors("Tổng % hưởng phải đủ 100%", ["departments_support" => []]);
            }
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
        $contract = FirmContract::query()->with('customer', 'employee_create')->findOrFail($id);
        if (!$contract->canView()) {
            return view('not_found');
        }

        if ($contract->type == FirmContract::HOP_DONG_NGUYEN_TAC || $contract->type == FirmContract::HDNT_PLBS) {
            return redirect(route('principleContract.supportAccounting', $contract->id));
        } elseif ($contract->type == FirmContract::DON_HANG_NGUYEN_TAC) {
            return redirect(route('principleOrder.supportAccounting', $contract->id));
        }
        $company_id = $contract->employee_create->info->company_id;
        $support_accounting = $firmSupportAccountingService->getAccountingInfo($contract);
        $contract->getLogApproves($contract->id, FirmContract::class);
        $isPreview = $contract->status != FirmContract::CHO_DUYET || $contract->type == FirmContract::DON_HANG_NGUYEN_TAC;
        $currentUser = auth()->user();
        if ($contract->type == FirmContract::HOP_DONG_DU_AN) {
           // $previewFull = $contract->employee_create->info->department->department_lead_id == $currentUser->id;
            $previewFull = true;
            $title = 'Phân tích giá';
        } else {
            $title = 'Hỗ trợ hạch toán';
            $previewFull = $currentUser->can('Xem đầy đủ hỗ trợ hạch toán');
        }
        $support_accounting['type'] = $contract->type;
        return view('sale.firm.accounting.index', compact(['contract', 'support_accounting', 'isPreview', 'title', 'previewFull', 'company_id']));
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
        if (!$contract->canTranferApprove()) {
            return $this->responseErrors('Bạn không có quyền duyệt hiệu lực hợp đồng này!');
        }

        if ($request->status && $contract->type == FirmContract::DON_HANG_NGUYEN_TAC) {
            //Kiêm tra xem HĐNT còn hiệu lực không
            $firmContract = FirmContract::query()->find($contract->parent_contract_id);
            if ($firmContract) {
                if ($firmContract->status == FirmContract::HET_HIEU_LUC) {
                    return $this->responseErrors('Không thể duyệt đơn hàng hợp đồng này vì HĐNT đã hết hiệu lực!');
                }
            }
        }
        $data = $request->only([
            'source_of_capital',
            'discount_tndn_percent',
            'redundancy_cost',
            'bonus_contract_before_vat',
            'department_main',
            'departments_support',
            'total_contract_execution_costs',
            'contract_execution_costs'
        ]);
        DB::beginTransaction();
        try {
            $current_user = auth()->user();
            if ($request->approver_id) {
                $contract->approver_id = $request->approver_id;
            } else {
                $contract->status = $request->status ? FirmContract::CO_HIEU_LUC : FirmContract::TU_CHOI;
                if ($contract->approver_id) {
                    $url = route("firmContract.show", $contract->id, false);
                    if ($contract->status == FirmContract::CO_HIEU_LUC) {
                        $content = 'Hợp đồng '.$contract->code.' của '.$contract->employee_create->fullname.' đã được '.$current_user->fullname . " phê duyệt.";
                        // Gữi đến các tài khoản tham gia
                        $implement_employees = ImplementEmployee::where('contractable_id', $id)
                            ->where('contractable_type', FirmContract::class)
                            ->pluck('employee_id')
                            ->toArray();
                        foreach ($implement_employees as $e_id) {
                                NotificationHelper::sendNotify($e_id, $url, $content);
                        }
                        $approver_ids = EmployeeManageDepartment::query()
                            ->where('department_id', $contract->department_id)
                            ->whereNotIn('employee_id', $implement_employees)
                            ->pluck('employee_id')
                            ->toArray();
                    } else {
                        $content = 'Hợp đồng '.$contract->code.' của '.$contract->employee_create->fullname.' đã được '.$current_user->fullname . " không duyệt.";
                        $approver_ids = EmployeeManageDepartment::query()
                            ->where('department_id', $contract->department_id)
                            ->pluck('employee_id')
                            ->toArray();
                    }

                    foreach ($approver_ids as $approver_id) {
                        NotificationHelper::sendNotify($approver_id, $url, $content);
                    }
                }


                $contract->approve_comment = $request->status ? $request->note : null;
                $contract->approved_time = Carbon::now();
                $contract->approver_id = $current_user->id;

                if ($contract->status == FirmContract::CO_HIEU_LUC && $firmContractService->overMaxExtraPricePercent($contract, $current_user->id)) {
                    return $this->responseErrors("Hợp đồng vượt quá hạn mức Doanh số vượt trội. Vui lòng chuyển duyệt BGD");
                }




            }

            if ($contract->status == FirmContract::CO_HIEU_LUC || $contract->status == FirmContract::CHO_DUYET) {
                $contract->over_date = $request->over_date;
                $contract->interest_rate = auth()->user()->info->company->interest_rate;
                $contract->save();
                $contract_ = clone $contract;
                $firmSupportAccountingService->calculate($contract_, $data, $contract->status == FirmContract::CO_HIEU_LUC);
            } elseif ($contract->status == FirmContract::TU_CHOI) {
                $contract->approver_id = null;


                $firm_sp = FirmSupportAccounting::query()->where('contractable_id', $contract->id)->where('contractable_type', FirmContract::class)->first();
                if ($firm_sp) {
                    FirmSupportAccountingDepartmentDetail::query()->where('firm_support_accounting_id', $firm_sp->id)->delete();
                    FirmSupportAccountingDepartment::query()->where('firm_support_accounting_id', $firm_sp->id)->delete();
                    FirmSupportAccountingEmployee::query()->where('firm_support_accounting_id', $firm_sp->id)->delete();
                    $firm_sp->delete();
                }

            }

            $contract->save();

            if ($contract->status == FirmContract::CO_HIEU_LUC) {
                ContractApproveHistoryService::saveLogApprove($contract->id, FirmContract::class, $request->note,
                    ContractApproveHistory::DUYET);
                $url = route("firmContract.show", $contract->id, false);
                $content = $current_user->fullname . " đã duyệt hiệu lực hợp đồng của bạn.";
            } elseif ($contract->status == FirmContract::CHO_DUYET) {
                ContractApproveHistoryService::saveLogApprove($contract->id, FirmContract::class, $request->note,
                    ContractApproveHistory::CHUYEN_DUYET);
                $url = route("firmContract.supportAccounting", $contract->id, false);
                $content = "Bạn có một hợp đồng cần duyệt hiệu lực từ " . $current_user->fullname;
            } else {
                ContractApproveHistoryService::saveLogApprove($contract->id, FirmContract::class, $request->note,
                    ContractApproveHistory::KHONG_DUYET);
                $url = route("firmContract.edit", $contract->id, false);
                $content = $current_user->fullname . " không duyệt hiệu lực hợp đồng của bạn.";
            }
            NotificationHelper::sendNotify($request->approver_id ?: $contract->created_by, $url, $content);
            DB::commit();
            return $this->responseSuccess("Thành công!");
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            dd($e);
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @param Request $request
     * @param FirmContractProductExportService $firmContractProductExportService
     * @param $id
     * @return JsonResponse
     */
    public function getDataForWarehouseExport(Request $request, FirmContractProductExportService $firmContractProductExportService, $id): JsonResponse
    {
        /** @var FirmContract $contract */
        $contract = FirmContract::query()
            ->with([
                'tabs' => function ($q) use ($request) {
                    if (isset($request->type)) {
                        $q->where('tab_combo_product', $request->type);
                    }
                    if ($request->type == 0) {
                        $q->whereRaw(DB::raw('combo_campaign_id is NULL OR (combo_campaign_id is not NULL and tab_combo_product = 0)'));
                    }
                }
            ])
            ->where([
                'id' => $id,
                'created_by' => auth()->id()
            ])->firstOrFail();
        if (!$contract->canProductExport()) {
            return $this->responseErrors("Không thể chọn hợp đồng này");
        }
        $vat_percent_options = $contract->tabs->map(function ($tab) {
            return $tab->vat_percent;
        });
        $vat_percent_options = array_unique($vat_percent_options->toArray());

        if (!$request->tab_ids || (isset($request->tab_ids) && !$request->tab_ids[0]) ) {
            $contract->vat_percent_options = $vat_percent_options;
            $data = $contract;
        } else {
            $data = $firmContractProductExportService->getDataForWarehouseExport($contract, $request->tab_ids, $request->type);
            $data['parent']['vat_percent_options'] = $vat_percent_options;
        }
        return $this->responseSuccess($data);
    }

    /**
     * @param FirmContractService $firmContractService
     * @param $id
     * @return JsonResponse
     */
    public function getDataForPrincipleOrder(FirmContractService $firmContractService, $id): JsonResponse
    {
        /** @var FirmContract $contract */
        $contract = FirmContract::query()
            ->where([
                'id' => $id,
                'created_by' => auth()->id()
            ])->firstOrFail();

        if (!$contract->canProductExport()) {
            return $this->responseErrors("Không thể chọn hợp đồng này");
        }
        $data = $firmContractService->getDataForPrincipleOrder($contract->id);
        return $this->responseSuccess($data);
    }

    /**
     * @param Request $request
     * @param FirmContractProductExportService $firmContractProductExportService
     * @param $id
     * @return JsonResponse
     */
    public function getDataForWarehousePrepick(
        Request                          $request,
        FirmContractProductExportService $firmContractProductExportService,
                                         $id
    ): JsonResponse
    {
        /** @var FirmContract $contract */
        $contract = FirmContract::query()
            ->with('tabs')
            ->where([
                'id' => $id,
                'created_by' => auth()->id()
            ])->firstOrFail();
        if (!$contract->canProductPrepick()) {
            return $this->responseErrors('Không có quyền!');
        }
        $data = $firmContractProductExportService->getDataForWarehousePrepick($contract);
        return $this->responseSuccess($data);
    }

    /**
     * @param Request $request
     * @param FirmContractBorrowSellService $firmContractBorrowSellService
     * @param $id
     * @return JsonResponse
     */
    public function getDataForBorrowSell(
        Request                       $request,
        FirmContractBorrowSellService $firmContractBorrowSellService,
                                      $id
    ): JsonResponse
    {
        /** @var FirmContract $contract */
        $contract = FirmContract::query()
            ->with('tabs')
            ->where([
                'id' => $id,
                'created_by' => auth()->id()
            ])->firstOrFail();
        if (!$contract->canProductExport()) {
            return $this->responseErrors("Không thể chọn hợp đồng này");
        }
        $vat_percent_options = $contract->tabs->map(function ($tab) {
            return $tab->vat_percent;
        });
        $vat_percent_options = array_unique($vat_percent_options->toArray());
        if (!$request->tab_ids) {
            $contract->vat_percent_options = $vat_percent_options;
            $data = $contract;
        } else {
            $data = $firmContractBorrowSellService->getDataForBorrowSell($contract, $request->tab_ids);
            $data['vat_percent_options'] = $vat_percent_options;
        }
        return $this->responseSuccess($data);
    }

    /**
     * @param FirmContractCostService $firmContractCostService
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function getDataForServiceExport(FirmContractCostService $firmContractCostService, Request $request, $id): JsonResponse
    {
        /** @var FirmContract $contract */
        $contract = FirmContract::query()
            ->with('tabs')
            ->where([
                'id' => $id,
                'created_by' => auth()->id()
            ])->firstOrFail();
        if (!$contract->canProductExport()) {
            return $this->responseErrors("Không thể chọn hợp đồng này");
        }
        $delivery_cost = $request->get('delivery_cost');
        if ($delivery_cost && !$contract->canRequestAccountingDelivery()) {
            return $this->responseErrors("Không thể yêu cầu hạch toán chi phí vận chuyển cho hợp đồng này");
        }
        $data = $firmContractCostService->getDataForServiceExport($contract, $delivery_cost);
        return $this->responseSuccess($data);
    }

    /**
     * @param $id
     * @return RedirectResponse
     * @throws Exception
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
            "message" => "Xóa hợp đồng thành công!",
            "alert-type" => "success"
        );
        return redirect()->route($this->route . '.index')->with($message);
    }

    /**
     * @param $id
     * @return RedirectResponse
     * @throws Exception
     */
    public function close($id): RedirectResponse
    {
        /** @var FirmContract $contract */
        $contract = FirmContract::findOrFail($id);
        if (!$contract->canClose()) {
            $message = array(
                "message" => "Không thể đóng!",
                "alert-type" => "warning"
            );
            return redirect()->back()->with($message);
        }
        $contract->status = FirmContract::DONG;
        $contract->save();
        // chuyển trạng thái phụ lục bổ sung, giảm sang đóng
        foreach ($contract->all_annexes as $add) {
            $add->status = FirmContract::DONG;
            $add->save();
        }
        $message = array(
            "message" => "Đóng hợp đồng thành công!",
            "alert-type" => "success"
        );
        return redirect()->back()->with($message);
    }

    public function cancelApprove(Request $request, $id)
    {
        DB::beginTransaction();
        try {
             /** @var FirmContract $contract */
            $contract = FirmContract::findOrFail($id);
            $contract->status = FirmContract::TU_CHOI;
            $contract->approve_comment = $request->approve_comment;
            $contract->approver_id = null;
            $contract->save();
            ContractApproveHistoryService::saveLogApprove($contract->id, FirmContract::class, $request->approve_comment,
                    ContractApproveHistory::KHONG_DUYET);
            $firm_sp = FirmSupportAccounting::query()->where('contractable_id', $id)->where('contractable_type', FirmContract::class)->first();
            FirmSupportAccountingDepartmentDetail::query()->where('firm_support_accounting_id', $firm_sp->id)->delete();
            FirmSupportAccountingDepartment::query()->where('firm_support_accounting_id', $firm_sp->id)->delete();
            FirmSupportAccountingEmployee::query()->where('firm_support_accounting_id', $firm_sp->id)->delete();
            $firm_sp->delete();
            DB::commit();
            return $this->responseSuccess([], 'Thao tác thành công!');
        } catch (Exception $e) {
            Log::error($e);
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }

    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function paymentManage($id)
    {
        /** @var FirmContract $contract */
        $contract = FirmContract::query()->with('payments')->findOrFail($id);
        $firmContractService = new FirmContractService();
        $data = $firmContractService->getDataForShow($contract->id);
        // $data['documents'] = [];
        // if($data['valid_approve_document']) {
        //     $data['documents'] = explode(',', $data ['valid_approve_document'] ?? '');
        //     $data['documents'] = array_filter($data['documents'], function ($val, $k) {
        //         return $val != " ";
        //     }, ARRAY_FILTER_USE_BOTH);
        // }

        $templates = [];

        // lấy dữ liệu tính lãi
        $interest_service = new FirmContractInterestService();
        $data_interest = $interest_service->getData($id);
        return view('sale.firm.contracts.payment_manage', compact(['templates', 'contract', 'data', 'data_interest']));
    }


    /**
     * @param $id
     * @param FirmContractPrint $printService
     * @return Application|Factory|View
     */
    public function print($id, FirmContractPrint $printService)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        $firmContractService = new FirmContractService();
        $data = $firmContractService->getDataForShow($firm_contract->id);

        $dataPrint = $printService->handlePrint($firm_contract, $data);
        $template = fillReport($firm_contract->template, $dataPrint);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    /**
     * @param $id
     * @param Request $request
     * @return Application|Factory|View
     */
    public function printExtraProduct($id, Request $request)
    {
        /** @var FirmContract $firm_contract */
        $firm_contract = FirmContract::query()->findOrFail($id);
        if (!$firm_contract->canView()) {
            return view('not_found');
        }
        $printService = new FirmContractPrint();
        $dataPrint = $printService->getPrintProductData($request->get('template_type'), $firm_contract);
        $template = fillReport($firm_contract->template_print_product, $dataPrint);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    /**
     * @param $id
     * @param FirmSupportAccountingService $firmSupportAccountingService
     * @return Application|Factory|View|void
     */
    public function printAccounting($id, FirmSupportAccountingService $firmSupportAccountingService)
    {
        try {
            /** @var FirmContract $contract */
            $contract = FirmContract::query()->findOrFail($id);

            $support_accounting = $firmSupportAccountingService->getAccountingInfo($contract);

            $template = (new PrintSupportAccountingService($support_accounting, $contract))->getPrintTemplate();
            return view('print', compact('template'));
        } catch (Exception $exception) {
            dd($exception);
        }

    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function printShortAccounting($id)
    {
        /** @var FirmContract $contract */
        $contract = FirmContract::query()->findOrFail($id);
        $firmSupportAccountingService = new FirmSupportAccountingService();
        $support_accounting = $firmSupportAccountingService->getAccountingInfo($contract);
        $template = (new PrintSupportAccountingService($support_accounting, $contract, true))->getPrintTemplate();
        return view('print', compact('template'));
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function getDataForBillPaymentRequest(Request $request, $id): JsonResponse
    {
        /** @var FirmContract $contract */
        $contract = FirmContract::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by', 'customer_id')->first();

        $contract->contract_created_by = $contract->employee_create->info->fullname;
        list($status, $message, $data) = $contract->getDataForBillPaymentRequest($request->type, $request);
        $contract->payment_money = $data;

        if (!$status) {
            return $this->responseErrors($message);
        }
        return $this->responseSuccess($contract);
    }

    public function updateDocuments(Request $request, $id)
    {
        $json = new \stdClass();
        $contract = FirmContract::findOrFail($id);
        if (!$contract->canUpdateValidDocument()) {
            $json->success = false;
            $json->message = "Không thể cập nhật tài liệu hợp đồng này!";
            return response()->json($json);
        }

        $rules = [
            'valid_approve_document' => 'required|array|min:1',
            'valid_approve_document.*' => 'required|file'
        ];

        $validate = Validator::make(
            $request->all(),
            $rules,
            [
                'valid_approve_document.*.required' => 'Bắt buộc phải chọn',
                'valid_approve_document.*.file' => 'Không hợp lệ',
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Cập nhật thất bại!";
            return response()->json($json);
        }

        if ($request->valid_approve_document) {
            $s3Client = new CmcS3Helper();
            $results = $s3Client->putFiles($request->valid_approve_document, 'firm_contracts');
            $results[] = $contract->valid_approve_document;
            $contract->valid_approve_document = join(', ', $results);
        }
        $contract->save();

        $json->success = true;
        $json->message = "Cập nhật thành công!";

        $documents = array_filter(explode(',', $contract->valid_approve_document ?? ''), function ($val, $k) {
            return $val != " ";
        }, ARRAY_FILTER_USE_BOTH);

        $json->data = $documents;
        return response()->json($json);
    }

    public function printAcceptanceDeliveryReport(Request $request, $id)
    {
        $object = FirmContract::with(
            [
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
            ->where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $servicePrint = new FirmContractPrint();
        $template = $servicePrint->getAcceptanceDeliveryTemplate($request, $object);

        return view('print', compact('template'));
    }

    public function getExportForAssembly(Request $request) {
        if (!$request->exportable_type || !$request->exportable_id) {
            return $this->responseErrors('Không đủ thông tin');
        }
        // $exist = AssemblyRequest::query()->where('exportable_id', $request->exportable_id)
        // ->where('exportable_type', $request->exportable_type)
        // ->first();
        // if ($exist) {
        //     return $this->responseErrors('Phiếu đã được lập yêu cầu.Vui lòng kiểm tra lại!');
        // }
        if ($request->exportable_type == ProductExportRequest::class) {
            $products = ProductExportRequest::getExportForAssembly($request);
        } else if ($request->exportable_type == BorrowSellRequest::class) {
            $products = BorrowSellRequest::getExportForAssembly($request);
        }

        return $this->responseSuccess($products);
    }

    public function getDataForFirmContractProduct(Request $request) {
        $object = FirmContract::query()->where('id', $request->id)
            ->with([
                'customer' => function ($q) {
                    $q->with([
                        'deputies' => function ($query) {
                            $query->select(['name', 'role', 'id', 'customer_id']);
                        },
                        'parent' => function ($q1) {
                            $q1->with([
                                'deputies' => function ($q2) {
                                    $q2->select(['name', 'role', 'id', 'customer_id']);
                                }
                            ]);
                        }
                    ]);
                },
                'tabs',
                'groups',
                'final_products',
                'revenue_costs',
                'signer.info',
                'signer.roles'
            ])
            ->first();
            $products = [];
            $final_products = $object->final_products;
            foreach ($final_products as $product) {
                $key = $product->product_id . "|" . $product->unit_id;
                $product = $product->toArray();
                $product['product_code'] = $product['code'];
                $product['qty'] = $product['quantity'];
                if ($products[$key] ?? '') {
                    $products[$key]['qty'] += $product['qty'];
                } else {
                    $products[$key] = $product;
                }
            }
            $products = array_values($products);
        return $this->responseSuccess($products);
    }

    public function getDataAssignOther ($id) {
        $firm_contract = FirmContract::query()->with(['revenue_costs', 'costs'])->find($id);
        $exist = AssignOtherRequest::query()->where('firm_contract_id', $id)
        ->first();
        if ($exist) {
            return $this->responseErrors('Phiếu đã được lập yêu cầu.Vui lòng kiểm tra lại!');
        }
        $costData = [];
        $costs = $firm_contract->revenue_costs;
        foreach ( $costs as $item) {
            $costData[] = array_merge($item->toArray(), [
                'cost_name' => $item['name'],
                'value_after_extra' => $item->price + $item->value_extra
            ]);
            // $costData[] = [
            //     'cost_name' => $item->name,
            //     'value_after_extra' =>  $item->price + $item->value_extra
            // ];
            // $item->cost_name = $item->name;
            // $item->value_after_extra = $item->price + $item->value_extra;
        }
        // Lấy PLBS
        $firm_contract_extras = FirmContract::query()
            ->with(['revenue_costs', 'costs'])
            ->where('parent_contract_id', $id)
            ->get();
        foreach ($firm_contract_extras as $extra) {
            $cost_extras = $extra->revenue_costs;
            foreach ($cost_extras as $item) {
                $costData[] = array_merge($item->toArray(), [
                    'cost_name' => $item['name'],
                    'value_after_extra' => $item->price + $item->value_extra
                ]);
                // $costData[] = [
                //     'cost_name' => $item->name,
                //     'value_after_extra' =>  $item->price + $item->value_extra
                // ];
                // $item->cost_name = $item->name;
                // $item->value_after_extra = $item->price + $item->value_extra;
            }
        }
        return $this->responseSuccess($costData);
    }

    public function extend(Request $request, $id)
    {
        $json = new stdClass();
        $object = FirmContract::findOrFail($id);
        if (!$object->canExtend()) {
            $json->success = false;
            $json->message = "Bạn không có quyền gia hạn HĐNT này";
            return Response::json($json);
        };

        // Check HĐ hiệu lực
        $valid = FirmContract::where('price_type', $object->price_type)
            ->where('customer_id', $object->customer_id)
            ->where('id', '!=', $object->id)
            ->where('type', '=', FirmContract::HOP_DONG_NGUYEN_TAC)
            ->where('status', FirmContract::CO_HIEU_LUC)
            ->first();

        if ($valid) {
            $json->success = false;
            $json->message = "Đã tồn tại HĐNT có hiệu lực khác";
            return Response::json($json);
        }
        $currentUntilDate = $object->until_date;
        if ($object->attachments) {
            $rule = [
                'until_date' => [
                    'required',
                    'date',
                    'after:today',
                    function ($attribute, $value, $fail) use ($currentUntilDate) {
                        if ($value == $currentUntilDate) {
                            $fail('Vui lòng nhập ngày gia hạn khác với ngày hiện có');
                        }
                    },
                ],
                'attachments' => 'nullable|array|min:1',
                'attachments.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png,zip,docx,doc,xls,xlsx|max:30240'
            ];
        } else {
            $rule = [
                'until_date' => [
                    'required',
                    'date',
                    'after:today',
                    function ($attribute, $value, $fail) use ($currentUntilDate) {
                        if ($value == $currentUntilDate) {
                            $fail('Vui lòng nhập ngày gia hạn khác với ngày hiện có');
                        }
                    },
                ],
                'attachments' => 'required|array|min:1',
                'attachments.*' => 'required|file|mimes:pdf,jpg,jpeg,png,zip,docx,doc,xls,xlsx|max:30240'
            ];
        }

        $validate = FacadesValidator::make(
            $request->all(),
            $rule
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Gia hạn thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $object->until_date = $request->until_date;
            $object->status = FirmContract::GIA_HAN_CHO_DUYET;
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'firm_contracts');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }

            $object->save();

            // Gữi thông báo duyệt
            $content = "Bạn có thông báo cần gia hạn chờ duyệt HĐNT tắc từ " . auth()->user()->fullname;
            $url = route("principleContract.show", $object->id, false);
            NotificationHelper::sendNotifyWithPermission('Duyệt hợp đồng nguyên tắc', $url, $content);

            DB::commit();
            $json->success = true;
            $json->message = "Thao tác thành công!";

            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
            $json->success = false;
            $json->message = "Đã có lỗi xảy ra!";
            return Response::json($json);
        }
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $req = FirmContract::findOrFail($id);
        if (!$req->canEdit()) {
            $json->success = false;
            $json->message = "Không có quyền";
            return Response::json($json);
        };
        $attachments = explode(", ", $req->attachments);
        if (!$request->file || !in_array($request->file, $attachments)) {
            $json->success = false;
            $json->message = "Không có file";
            return Response::json($json);
        }
        if (file_exists(public_path().$request->file)) unlink(public_path().$request->file);
        $attachments = array_diff($attachments, [$request->file]);
        $req->attachments = join(", ", $attachments);
        $req->save();
        $json->success = true;
        $json->message = "Xóa thành công";
        $json->data = $req;
        return Response::json($json);
    }

    public function updateFile(Request $request, $id)
    {
        $object = FirmContract::findOrFail($id);
        $rule = [
            'attachments.*' => 'nullable|file|mimes:pdf,png,jpg,docx,doc,xls,xlsx,jpeg|max:13048',
        ];
        $messages = [
            'attachments.*.max' => 'File đính kèm không được quá 13 MB.',
            'attachments.*.mimes' => 'File đính kèm phải là file PDF, PNG, JPG, DOCX, DOC, XLS, XLSX, JPEG.',
            'attachments.*.required' => 'Bắt buộc phải đính kèm.',
        ];
        $validate = Validator::make(
            $request->all(),
            $rule,
            $messages
        );

        if ($validate->fails()) {
            return $this->responseErrors('Cập nhật file thất bại!', $validate->errors());
        }
        DB::beginTransaction();
        try {
            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'firm_contracts');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
            }
            $object->save();

            DB::commit();
            return $this->responseSuccess($object, 'Cập nhật file thành công');
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function exportList(Request $request) {
        $objects = FirmContractDatatable::searchByFilter($request)->get();

        if (count($objects) < 3000) {
            $printService = new FirmContractService();
            $result = $printService->getDataForExport($objects, $request);
            $title = '';
            if($request->contract_type == FirmContract::HOP_DONG) {
                $title = 'danh_sach_hop_dong_ban_vat_tu_hang_hoa_thiet_bi.xlsx';
            } else if($request->contract_type == FirmContract::HOP_DONG_DU_AN) {
                $title = 'danh_sach_hop_dong_du_an.xlsx';
            } else if($request->contract_type == FirmContract::HOP_DONG_NGUYEN_TAC) {
                $title = 'danh_sach_hop_dong_nguyen_tac.xlsx';
            } else if($request->contract_type == FirmContract::DON_HANG_NGUYEN_TAC) {
                $title = 'danh_sach_don_hang_nguyen_tac.xlsx';
            }

            return (new FirmContractExportExcel())
                ->forData($result)
                ->download($title);
        } else {
            $user = auth()->user();
            FirmContractExportMailJob::dispatch($user, $objects, $request);
            $message = array(
                "message" => "Danh sách hợp đồng bán vật tư, hàng hóa, thiết bị sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }
}

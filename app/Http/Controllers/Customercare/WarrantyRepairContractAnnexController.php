<?php

namespace App\Http\Controllers\Customercare;

use App\Employee;
use App\ExcelExports\FirmContractExportExcel;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\WarrantyRepairContractStoreRequest;
use App\Http\Requests\WarrantyRepairServiceContractAnnexStoreRequest;
use App\Http\Requests\WarrantyRepairServiceContractStoreRequest;
use App\Http\Requests\WarrantyRepairStoreRequest;
use App\Http\Requests\WrContractApproveRequest;
use App\Http\Traits\ResponseTrait;
use App\Jobs\WarrantyRepairContractExportMailJob;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WarrantyRequest;
use App\Model\Customers\WarrantyRepairRequest;
use App\Model\Customers\WarrantyRepairHandleRequest;
use App\Model\Customers\WrAssignTask;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractCost;
use App\Model\Customers\WrServiceContractExtendProductService;
use App\Model\Customers\WrServiceContractExtendProductServiceItem;
use App\Model\Customers\WrServiceContractItem;
use App\Model\Customers\WrServiceContractMerchandise;
use App\Model\Customers\WrServiceContractProduct;
use App\Model\Customers\WrServiceContractProductItem;
use App\Model\Customers\WrServiceContractProductService;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Product\Unit;
use App\Services\PrintTemplate\WarrantyRepairServiceContractPrint;
use App\Services\Sale\PrintWrSupportAccountingService;
use App\Services\Sale\WarrantyRepairSupportAccountingService;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use App\Model\Sale\Customer;
use App\Model\Sale\ServiceLevel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use App\Product;
use App\Services\Sale\Firm\Contract\FirmContractService;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class WarrantyRepairContractAnnexController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.warranty_repair_contract_annexs';

    public function index(Request $request)
    {
        $permission = $request->permission ?: 'index';
        $type = $request->type ?: 'index';
        return view($this->view . '.index', compact(['type', 'permission']));
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function searchData(Request $request)
    {
        $objects = WrServiceContract::searchByFilter($request, 'annex');
        return Datatables::of($objects)
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('link', function ($object) {
                return '<a href="' . route('WarrantyRepairContractAnnex.show', $object->id) . '" title="Xem">' . $object->code . '</a>';
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, WrServiceContract::STATUSES_ANNEX);
            })
            ->editColumn('approver', function ($object) {
                return $object->approver_id ? $object->approver->fullname : '';
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format('d/m/Y - H:i') : '';
            })
            ->addColumn('action', function ($object) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';

                if ($object->canApprove()) {
                    $result .= ' <a href="' . route('WarrantyRepairContractAnnex.show', $object->id) . '" title="Duyệt" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Duyệt</a>';
                }

                if ($object->canEdit()) {
                    $result = $result . ' <a href="' . route('WarrantyRepairContractAnnex.edit', $object->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                    $result = $result . ' <a href="' . route('WarrantyRepairContractAnnex.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }

                // if ($object->canManagePayment()) {
                //     $result = $result . ' <a href="' . route('WarrantyRepairContractAnnex.paymentManage',
                //             $object->id) . '" title="Quản lý hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i> Quản lý hợp đồng</a>';
                // }


                $result = $result . ' <a href="' . route('WarrantyRepairContractAnnex.print', $object->id) . '" target="_blank" title="In" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In</a>';

                $result = $result . '</div></div>';
                return $result;
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('total_after_vat', function ($object) {
                return number_format($object->total_after_vat);
            })
            ->editColumn('customer', function ($object) {
                return $object->customer->code . ' - ' . $object->customer_name;
            })
            ->editColumn('contact_user', function ($object) {
                return $object->customer_contact_name.' - '.$object->customer_contact_phones;
            })
            ->editColumn('information_date', function ($object) {
                return $object->wr_information ? Carbon::parse($object->wr_information->approved_time)->format('d/m/Y - H:i') : '';
            })

            ->rawColumns(['status', 'action', 'link'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function checkCreate(Request $request)
    {
        $exist_wr_assign_task = WrAssignTask::where('wr_service_contract_id', $request->id)->whereNull('parent_id')->where('type', WrAssignTask::HOP_DONG)->whereNotIn('status', [3,9])->exists();
        if ($exist_wr_assign_task) {
            return $this->responseErrors('Hợp đồng đang có phiếu giao việc chưa hoàn thành!');
        }
        return $this->responseSuccess();
    }

    /**
     * @return Application|Factory|View
     */
    public function create(Request $request)
    {
        return view($this->view . '.create');
    }

    /**
     * @param WarrantyRepairServiceContractStoreRequest $request
     * @return JsonResponse
     */
    public function store(WarrantyRepairServiceContractStoreRequest $request)
    {
        $storeData = $request->only([
            'parent_id',
            'code',
            'warranty_repair_request_id',
            'warranty_repair_handle_request_id',
            'wr_information_id',
            'wr_service_quotation_id',
            'customer_address',
            'customer_contact_id',
            'customer_contact_name',
            'customer_contact_phones',
            'customer_id',
            'customer_mobile',
            'customer_name',
            'customer_code',
            'customer_tax_code',
            'delivery_place',

            'customer_tax',
            'customer_identity_card_number',
            'customer_grant_date',
            'customer_grant_location',
            'customer_deputy_id',
            'customer_deputy_role',
            'customer_deputy_name',

            'customer_account_number',
            'customer_account_name',
            'customer_bank_name',
            'customer_bank_province',
            'customer_bank_branch',
            'note',
            'template',
            'contract_type',
            'signer_id',
            'signer_role_id',
            'company_account_number',

            'status',
            'vat_percent',
            'vat_cost',
            'total_after_vat',
            'total_before_vat',
            'market_cost',

            'merchandise_discount',
            'work_repair_discount',
            'service_repair_discount',
            'item_repair_discount',
            'work_maintain_discount',
            'item_maintain_discount',
            'department_reception_id',
            'summary_cost',
            'warranty',
            'repair_maintain',
            'sum_merchandise',
            'total'
        ]);
        DB::beginTransaction();
        try {
            $object = new WrServiceContract();
            $customer_type = Customer::where('id', $request->customer_id)->first('customer_type');
            $object->fill($storeData);
            $object->customer_type = $customer_type->customer_type;
            $object->parent_id = $request->parent_id;
            $object->type = WrServiceContract::PL_GIAM;
            $object->save();

            $extend_products = $request->extend_products;
            $costs = $request->costs;
            $product_repairs = $request->product_repairs;

            if ($product_repairs) {
                $object->syncProduct($product_repairs, WrServiceContractProduct::REPAIR);
            }
            if ($extend_products) $object->syncExtendProducts($extend_products);
            if ($costs) $object->syncCosts($costs);

            // sync merchandises
            $merchandises = $request->merchandises;
            if ($merchandises) $object->syncMerchandise($merchandises);

            $payments = $request->payments;
            if ($payments) $object->syncPayments($payments);


            if ($object->status == WrServiceContract::CHO_DUYET) {
                // cập nhật trạng thái về báo giá
                $wr_service_quotation = $object->wr_service_quotation;
                $wr_service_quotation->status = WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT;
                $wr_service_quotation->save();

                // cập nhật trạng thái về phiếu cung cấp thông tin
                $wr_information = $object->wr_information;
                if ($wr_information) {
                    $wr_information->status = WrServiceQuotation::STATUS_HAS_CONTRACT;
                    $wr_information->save();
                }

                $auth = auth()->user()->info;
                $department_employee_ids = EmployeeManageDepartment::query()
                    ->where('department_id', $auth->department_id)
                    ->pluck('employee_id')
                    ->toArray();

                foreach ($department_employee_ids as $department_employee_id) {
                    $url = route('WarrantyRepairContractAnnex.show', $object->id, false);
                    $content = "Bạn có một phụ lục giảm hợp đồng dịch vụ sửa chữa mới cần duyệt từ " . Auth::user()->fullname;
                    NotificationHelper::sendNotify($department_employee_id, $url, $content);
                }
            }

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e);
        }
    }

    /**
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = WrServiceContract::getForShowAnnex($id);

        $object->wr_service_contract = WrServiceContract::getForShow($object->parent_id);
        return view($this->view . '.show', compact('object'));
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = WrServiceContract::getForEditAnnex($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }
        $object->wr_service_contract = WrServiceContract::getForShow($object->parent_id);

        return view($this->view . '.edit', compact('object'));
    }

    /**
     * @return Application|Factory|View
     */
    public function choiceReceptionDepartment($id)
    {
        $object = WrServiceContract::getForShow($id);
        if (!$object->canChoiceReceptionDepartment()) {
            return view('not_found');
        }
        return view($this->view . '.reception', compact('object'));
    }

    /**
     * @param $id
     * @param WarrantyRepairStoreRequest $request
     * @return JsonResponse
     */
    public function update(WarrantyRepairServiceContractAnnexStoreRequest $request, $id)
    {
        $object = WrServiceContract::findOrFail($id);
        $storeData = $request->only([
            'customer_address',
            'customer_contact_id',
            'customer_contact_name',
            'customer_contact_phones',
            'customer_id',
            'customer_mobile',
            'customer_name',
            'customer_code',
            'customer_tax_code',
            // 'customer_type',

            'customer_tax',
            'customer_identity_card_number',
            'customer_grant_date',
            'customer_grant_location',
            'customer_deputy_id',
            'customer_deputy_role',
            'customer_deputy_name',
            'delivery_place',

            'customer_account_number',
            'customer_account_name',
            'customer_bank_name',
            'customer_bank_province',
            'customer_bank_branch',
            'note',
            'template',
            'contract_type',
            'signer_id',
            'signer_role_id',
            'company_account_number',

            'status',
            'vat_percent',
            'vat_cost',
            'total_after_vat',
            'total_before_vat',
            'market_cost',

            'merchandise_discount',
            'work_repair_discount',
            'service_repair_discount',
            'item_repair_discount',
            'work_maintain_discount',
            'item_maintain_discount',
            'department_reception_id',
            'summary_cost',
            'warranty',
            'repair_maintain',
            'sum_merchandise',
            'total'
        ]);
        DB::beginTransaction();
        try {
            /** @var WrServiceContract $object */
            $customer_type = Customer::where('id', $request->customer_id)->first('customer_type');
            $object->fill($storeData);
            $object->customer_type = $customer_type->customer_type;
            $object->save();

            // clear wr service contract item
            WrServiceContractItem::query()->where('wr_service_contract_id', $object->id)->delete();

            $extend_products = $request->extend_products;
            $costs = $request->costs;
            $product_repairs = $request->product_repairs;

            if ($product_repairs) {
                $object->syncProduct($product_repairs, WrServiceContractProduct::REPAIR);
            }
            if ($extend_products) $object->syncExtendProducts($extend_products);
            if ($costs) $object->syncCosts($costs);

            // sync merchandises
            $merchandises = $request->merchandises;

            if ($merchandises) $object->syncMerchandise($merchandises);

            $payments = $request->payments;
            if ($payments) $object->syncPayments($payments);

            if ($object->status == WrServiceContract::CHO_DUYET) {
                // cập nhật trạng thái về báo giá
                $wr_service_quotation = $object->wr_service_quotation;
                $wr_service_quotation->status = WrServiceQuotation::STATUS_QUOTATION_HAS_CONTRACT;
                $wr_service_quotation->save();

                // cập nhật trạng thái về phiếu cung cấp thông tin
                $wr_information = $object->wr_information;

                if ($wr_information) {
                    $wr_information->status = WrServiceQuotation::STATUS_HAS_CONTRACT;
                    $wr_information->save();
                }


                $auth = auth()->user()->info;
                $department_employee_ids = EmployeeManageDepartment::query()
                    ->where('department_id', $auth->department_id)
                    ->pluck('employee_id')
                    ->toArray();

                foreach ($department_employee_ids as $department_employee_id) {
                    $url = route('WarrantyRepairContractAnnex.show', $object->id, false);
                    $content = "Bạn có một phụ lục giảm hợp đồng dịch vụ sửa chữa mới cần duyệt từ " . Auth::user()->fullname;
                    NotificationHelper::sendNotify($department_employee_id, $url, $content);
                }
            }

            if ($object->status == WrServiceContract::CO_HIEU_LUC) {
                $url = route('WarrantyRepairContractAnnex.show', $object->id, false);
                $content = "Phụ lục giảm hợp đồng dịch vụ SC - BH ". $object->code ." đã được duyệt bởi " . Auth::user()->fullname;
                NotificationHelper::sendNotify($object->created_by, $url, $content);
            }

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            return $this->responseErrors($e);
        }
    }

    // public function reception(WarrantyRepairServiceContractStoreRequest $request, $id)
    // {
    //     $object = WrServiceContract::findOrFail($id);
    //     $storeData = [
    //         'department_reception_id' => $request->department_reception_id,
    //     ];
    //     DB::beginTransaction();
    //     try {
    //         /** @var WrServiceContract $object */
    //         $object->fill($storeData);
    //         $object->save();
    //         if ($object->status == WrServiceContract::CO_HIEU_LUC) {
    //             $url = route('WrAssignTasks.create') . '?wr_service_contract_id='.$object->id;
    //             NotificationHelper::sendNotifyWithDepartment('Tạo phiếu giao việc', $url, 'Bạn có 1 yêu cầu tạo phiếu giao việc cần xử lý', $request->department_reception_id);
    //         }

    //         DB::commit();
    //         return $this->responseSuccess($object);
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         return $this->responseErrors($e->getMessage());
    //     }
    // }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete($id)
    {
        $object = WrServiceContract::findOrFail($id);
        if ($object->canEdit()) {
            $object->delete();

            // cập nhật trạng thái về báo giá
            $wr_service_quotation = $object->wr_service_quotation;
            $wr_service_quotation->status = WrServiceQuotation::STATUS_QUOTATION_APPROVED;
            $wr_service_quotation->save();

            // cập nhật trạng thái về phiếu cung cấp thông tin
            $wr_information = $object->wr_information;
            if ($wr_information) {
                $wr_information->status = WrServiceQuotation::STATUS_HAS_QUOTATION;
                $wr_information->save();
            }
        }

        return redirect()->route('WarrantyRepairContractAnnex.index');
    }

    /**
     * @param $id
     * @return JsonResponse
     */
    public function approve($id, Request $request)
    {

        /** @var WrServiceContract $contract */
        $contract = WrServiceContract::query()->findOrFail($id);
        if (!$contract->canApprove()) {
            return $this->responseErrors('Bạn không có quyền duyệt phụ lục hợp đồng này!');
        }

        DB::beginTransaction();
        try {
            $current_user = auth()->user();
            $contract->status = WrServiceContract::PLG_DA_DUYET;
            $contract->comment = $request->comment;
            $contract->approved_time = Carbon::now();
            $contract->approver_id = $current_user->id;
            $contract->save();
            $contract->updateAnnexQty();


            DB::commit();
            return $this->responseSuccess("Thành công!");
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
            dd($e);
            return $this->responseErrors($e->getMessage());
        }
    }

    public function getDataForWarehouseExport(Request $request, $id)
    {
        /** @var WrServiceContract $contract */
        $contract = WrServiceContract::where('id', $id)->firstOrFail();
        $data = null;
        if ($request->type == 1) {
            $data = $contract->getDataWarranty();
        } else if ($request->type == 2) {
            $data = $contract->getDataRepairMaintain();
        };
        return $this->responseSuccess($data);
    }

    public function reject (Request $request, $id) {
        $object = WrServiceContract::query()->find($id);

        if (!$object->canApprove()) {
            return $this->responseErrors('Không có quyền!');
        }
        $rule = [
            'comment' => 'required',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule
        );

        if ($validate->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validate->errors());
        }

        $object->status = WrServiceContract::DANG_TAO;
        $object->approver_id = null;
        $object->comment = $request->comment;

        $object->save();

        $current_user = auth()->user();
        $url = route("WarrantyRepairContractAnnex.edit", $object->id, false);
        $content = $current_user->fullname . " không duyệt phụ lục giảm hợp đồng SC - BH của bạn.";
        NotificationHelper::sendNotify($object->created_by, $url, $content);
        return $this->responseSuccess('Thao tác thành công!');

    }

    public function backContract (Request $request, $id) {
        $object = WrServiceContract::query()->find($id);
        if (!$object->canAssignTask()) {
            return $this->responseErrors('Không có quyền!');
        }
        $object->comment_deny = $request->note;
        $object->department_reception_id = null;

        $object->save();

        $current_user = auth()->user();
        $url = route("WarrantyRepairContractAnnex.choiceReceptionDepartment", $object->id, false);
        $content = $current_user->fullname . " Yêu cầu cần xác nhận lại phòng tiếp nhận xử lý.";
        NotificationHelper::sendNotify($object->created_by, $url, $content);
        return $this->responseSuccess('Thao tác thành công!');

    }

    public function getDataForBorrowSell($id)
    {
        /** @var WrServiceContract $contract */
        $contract = WrServiceContract::findOrFail($id);
        if (!$contract->canProductExport()) {
            return $this->responseErrors('Không thể chọn hợp đồng này');
        }
        $data = WrServiceContract::getDataForBorrowSell($id);
        return $this->responseSuccess($data);
    }


    public function print($id, Request $request)
    {
        try {
            $printService = new WarrantyRepairServiceContractPrint();

            $object = WrServiceContract::getForShow($id);

            $data = $printService->getDataPrint($object);

            $template = ReportTemplate::where('id', ReportTemplate::HOP_DONG_DICH_VU_BH_SC)->firstOrFail();

            $template = fillReport($template->template, $data);
            $template = clearNull($template);


            return view('print', compact('template'));
        }catch (\Exception $exception) {
            dd($exception);
        }

    }

    public function printAccounting($id)
    {
        try {
            $contract = WrServiceContract::getForShow($id);
            $supportAccountingService = new WarrantyRepairSupportAccountingService();
            $support_accounting = $supportAccountingService->getAccountingInfo($contract);

            $template = (new PrintWrSupportAccountingService($support_accounting, $contract))->getPrintTemplate();
            return view('print', compact('template'));
        } catch (Exception $exception) {
            dd($exception->getMessage());
        }

    }

    public function printShortAccounting($id)
    {
        $contract = WrServiceContract::getForShow($id);
        $supportAccountingService = new WarrantyRepairSupportAccountingService();
        $support_accounting = $supportAccountingService->getAccountingInfo($contract);

        $template = (new PrintWrSupportAccountingService($support_accounting, $contract, true))->getPrintTemplate();
        return view('print', compact('template'));
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function paymentManage($id)
    {
        $contract = WrServiceContract::getForShow($id);

        $data = WrServiceContract::getDataForPaymentManage($id);
//        $data['documents'] = [];
//        if($data['valid_approve_document']) {
//            $data['documents'] = explode(',', $data['valid_approve_document'] ?? '');
//            $data['documents'] = array_filter($data['documents'], function ($val, $k) {
//                return $val != " ";
//            }, ARRAY_FILTER_USE_BOTH);
//        }

        $templates = [];

        return view('customercare.warranty_repair_contracts.payment_manage', compact(['templates', 'contract', 'data']));
    }

    public function getForAdditionAnnex ($id) {
            $object = WrServiceContract::getForShow($id);
            if (!$object->canAdditionAnnex()) {
                return $this->responseErrors('Không có quyền!');
            }
            $object->parent_code = $object->code;
            $object->parent_id = $object->id;
            $object->wr_service_quotation_id = '';
            $object->wr_service_quotation_code = '';
            return $this->responseSuccess($object);
    }

    public function exportList(Request $request) {
        $request->request_type = 'annex';
        $objects = WrServiceContract::searchByFilter($request, $request->request_type)->get();
        if (count($objects) < 3000) {
            $printService = new WrServiceContract();
            $result = $printService->getDataForExport($objects, $request);

            return (new FirmContractExportExcel())
                ->forData($result)
                ->download('danh_sach_phu_luc_giam_hop_dong_sua_chua_bao_duong.xlsx');
        } else {
            $user = auth()->user();
            WarrantyRepairContractExportMailJob::dispatch($user, $objects, $request);
            $message = array(
                "message" => "Danh sách phụ lục giảm hợp đồng sửa chữa - bảo dưỡng sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }
}

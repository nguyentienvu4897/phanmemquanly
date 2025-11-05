<?php

namespace App\Http\Controllers\Customercare;

use App\Employee;
use App\ExcelExports\FirmContractExportExcel;
use App\Helpers\NotificationHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\WarrantyRepairContractStoreRequest;
use App\Http\Requests\WarrantyRepairServiceContractStoreRequest;
use App\Http\Requests\WarrantyRepairStoreRequest;
use App\Http\Requests\WrContractApproveRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WarrantyRequest;
use App\Model\Customers\WarrantyRepairRequest;
use App\Model\Customers\WarrantyRepairHandleRequest;
use App\Model\Customers\WrServiceContract;
use App\Model\Customers\WrServiceContractItem;
use App\Model\Customers\WrServiceContractProduct;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Product\Unit;
use App\Model\Sale\ContractApproveHistory;
use App\Services\PrintTemplate\WarrantyRepairServiceContractPrint;
use App\Services\Sale\PrintWrSupportAccountingService;
use App\Services\Sale\WarrantyRepairSupportAccountingService;
use Carbon\Carbon;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use App\Model\Sale\Customer;
use App\Model\Warehouse\ProductImportDirectDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use Illuminate\View\View;
use Yajra\DataTables\DataTables;
use App\Product;
use App\Services\Sale\ContractApproveHistoryService;
use App\Services\Sale\Firm\Contract\FirmContractService;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use App\Helpers\CmcS3Helper;
use App\Jobs\WarrantyRepairContractExportMailJob;
use stdClass;
use Illuminate\Support\Facades\Response;
use function GuzzleHttp\json_decode;

class WarrantyRepairContractsController extends Controller
{
    use ResponseTrait;

    protected $view = 'customercare.warranty_repair_contracts';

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
        $objects = WrServiceContract::searchByFilter($request, 'contract');
        return Datatables::of($objects)
            ->editColumn('created_at', function ($object) {
                return $object->created_at ? $object->created_at->format("d/m/Y - H:i") : '';
            })
            ->editColumn('link', function ($object) use ($request) {
                if ($request->type == 'assign-task') {
                    return '<span>'.$object->code.'</span>';
                } else {
                    return '<a href="' . route('WarrantyRepairContracts.show', $object->id) . '" title="Xem">' . $object->code . '</a>';
                }

            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, WrServiceContract::STATUSES);
            })
            ->editColumn('approver', function ($object) {
                return $object->approver_id ? $object->approver->fullname : '';
            })
            ->editColumn('approved_time', function ($object) {
                return $object->approved_time ? Carbon::parse($object->approved_time)->format('d/m/Y - H:i') : '';
            })
            ->addColumn('action', function ($object) use ($request) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->canView() && $request->type != 'assign-task' && $object->status != 3) {
                    $result .= ' <a href="' . route('WarrantyRepairContracts.supportAccounting', $object->id) . '" title="Xem HTHT" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i>Xem HTHT</a>';
                }
                if ($object->canTranferApprove() && $request->type != 'assign-task') {
                    $result .= ' <a href="' . route('WarrantyRepairContracts.supportAccounting', $object->id) . '" title="Duyệt" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Duyệt</a>';
                }

                if ($object->canEdit() && $request->type != 'assign-task') {
                    $result = $result . ' <a href="' . route('WarrantyRepairContracts.edit', $object->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                    $result = $result . ' <a href="' . route('WarrantyRepairContracts.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                }
                if ($object->canProductPrepick() && $request->type != 'assign-task') {
                    $result = $result . ' <a href="' . route('productPrepickRequest.create') . '?wr_service_contract='.$object->id.'" title="Tạo phiếu yêu cầu xuất giữ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Tạo phiếu yêu cầu xuất giữ</a>';
                }
                if ($object->canProductExport() && $request->type != 'assign-task') {
                    $result = $result . ' <a href="' . route('productExportRequest.create') . '?wr_service_contract_repair='.$object->id.'" title="Tạo phiếu yêu cầu xuất hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Tạo phiếu yêu cầu xuất hàng</a>';
                }
                if ($object->canProductExport() && $request->type != 'assign-task') {
                    $result = $result . ' <a href="' . route('borrowSellRequest.create') . '?wr_service_contract='.$object->id.'" title="Tạo phiếu yêu cầu xuất bán hàng mượn" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Tạo phiếu yêu cầu xuất bán hàng mượn</a>';
                }
                if ($object->canAssignTask()) {
                    $result = $result . ' <a href="javascript:void(0);" data-href="' . route('WrAssignTasks.create') . '?wr_service_contract_id='.$object->id.'" data-id="'.$object->id.'" title="Tạo phiếu giao việc" class="dropdown-item create-assign-task"><i class ="fa fa-angle-right"></i>   Tạo phiếu giao việc</a>';
                }

                if ($object->canRejectHandle()) {
                    $result = $result . ' <a href="' . route('WarrantyRepairContracts.backContract', $object->id) . '" title="Từ chối tiếp nhận xử lý" class="dropdown-item deny"><i class ="fa fa-angle-right"></i>Từ chối tiếp nhận xử lý</a>';
                }

                if ($object->canChoiceReceptionDepartment() && $request->type != 'assign-task') {
                    $result = $result . ' <a href="' . route('WarrantyRepairContracts.choiceReceptionDepartment', $object->id) . '" title="Thay đổi phòng tiếp nhận xử lý" class="dropdown-item"><i class ="fa fa-angle-right"></i>Thay đổi phòng tiếp nhận xử lý</a>';
                }

                if ($object->canManagePayment() && $request->type != 'assign-task') {
                    $result = $result . ' <a href="' . route('WarrantyRepairContracts.paymentManage',
                            $object->id) . '" title="Quản lý hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i> Quản lý hợp đồng</a>';
                }

                if ($object->canAccountingCost() && $request->type != 'assign-task') {
                    $result = $result . ' <a href="' . route('WrAccountingServiceRequest.create') .'?wr_service_contract_id='. $object->id.'" title="YC Hạch toán chi phí" class="dropdown-item"><i class ="fa fa-angle-right"></i>  Yêu cầu hạch toán chí phí</a>';
                }

                if ($object->canAdditionAnnex() && $request->type != 'assign-task') {
                    $result = $result . ' <a href="' . route('WarrantyRepairContractAdditionAnnex.create') .'?wr_service_contract_id='. $object->id.'" title="Phụ lục bổ sung" class="dropdown-item"><i class ="fa fa-angle-right"></i>  Lập phụ lục bổ sung </a>';
                }

                if ($object->canAnnex() && $request->type != 'assign-task') {
                    $result = $result . ' <a href="javascript:void(0);" data-href="' . route('WarrantyRepairContractAnnex.create') .'?wr_service_contract_id='. $object->id.'" data-id="'.$object->id.'" title="Phụ lục giảm" class="dropdown-item create-contract-annex"><i class ="fa fa-angle-right"></i>  Lập phụ lục giảm </a>';
                }


                if ($object->canSettlementContract()) {
                    $result = $result . ' <a href="' . route('settlementContract.create',
                            ['wr_service_contract_id' => $object->id]) . '" title="Quyết toán hợp đồng" class="dropdown-item" target="_blank"><i class ="fa fa-angle-right"></i> Quyết toán hợp đồng</a>';
                }

                if ($object->canFinishContract()) {
                    $result = $result . ' <a href="javascript:void(0);" data-href="' . route('WarrantyRepairContracts.finishContract', $object->id) . '" title="Đóng hợp đồng" class="dropdown-item finish-contract"><i class ="fa fa-angle-right"></i> Đóng hợp đồng</a>';
                }

                if ($object->canUnApproveContract()) {
                    $result = $result . ' <a href="javascript:void(0);" data-href="' . route('WarrantyRepairContracts.unApproveContract', $object->id) . '" title="Hủy duyệt hợp đồng" class="dropdown-item un-approve-contract"><i class ="fa fa-angle-right"></i> Hủy duyệt hợp đồng</a>';
                }

                if ($request->type != 'assign-task') {
                    $result = $result . ' <a href="' . route('WarrantyRepairContracts.print', $object->id) . '" target="_blank" title="In" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In</a>';
                }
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
    public function create()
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
            'is_market',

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
            'has_invoice',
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
            $object->code = $object->generateCode();
            $object->save();

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'warranty_repair_contracts');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
                $object->save();
            }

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

            // syncImplement
            $request['department_main'] = [
                'id' =>  auth()->user()->info->department_id,
                'status' =>  1,
                'department_id' =>  auth()->user()->info->department_id,
                'company_id' =>  auth()->user()->info->company_id,
                'employees' => [
                    [
                        'employee_id' => auth()->id(),
                        'employee_code' => auth()->user()->info->code,
                        'employee_name' => auth()->user()->info->fullname,
                        'is_current_user' => true,
                        'contribution_rate' => 100
                    ]
                ]
            ];

            $object->syncImplement($request, WrServiceContract::class);
            if ($object->status == WrServiceContract::CHO_DUYET || $object->status == WrServiceContract::DANG_TAO) {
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

                if ($object->status == WrServiceContract::CHO_DUYET) {
                    $auth = auth()->user()->info;
                    $department_employee_ids = EmployeeManageDepartment::query()
                        ->where('department_id', $auth->department_id)
                        ->pluck('employee_id')
                        ->toArray();

                    foreach ($department_employee_ids as $department_employee_id) {
                        $url = route('WarrantyRepairContracts.supportAccounting', $object->id, false);
                        $content = "Bạn có một hợp đồng dịch vụ sửa chữa mới cần duyệt từ " . Auth::user()->fullname;
                        NotificationHelper::sendNotify($department_employee_id, $url, $content);
                    }
                }
            }

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    /**
     * @return Application|Factory|View
     */
    public function show($id)
    {
        $object = WrServiceContract::query()->where('id', $id)->first();
        if($object->type == WrServiceContract::PL_BO_SUNG) {
            return redirect(route('WarrantyRepairContractAdditionAnnex.show', $object->id));
        } elseif ($object->type == WrServiceContract::PL_GIAM) {
            return redirect(route('WarrantyRepairContractAnnex.show', $object->id));
        }
        $object = WrServiceContract::getForShow($id);
        $object->getLogApproves($object->id, WrServiceContract::class);

        return view($this->view . '.show', compact('object'));
    }

    /**
     * @return Application|Factory|View
     */
    public function edit($id)
    {
        $object = WrServiceContract::getForShow($id);
        $object->getLogApproves($object->id, WrServiceContract::class);

        if (!$object->canEdit()) {
            return view('not_found');
        }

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
    public function update(WarrantyRepairServiceContractStoreRequest $request, $id)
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
            'has_invoice',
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
            'total',
            'is_market'
        ]);
        DB::beginTransaction();
        try {
            /** @var WrServiceContract $object */
            $customer_type = Customer::where('id', $request->customer_id)->first('customer_type');
            $object->fill($storeData);
            $object->customer_type = $customer_type->customer_type;
            $object->save();

            if ($request->attachments) {
                $s3Client = new CmcS3Helper();
                $results = $s3Client->putFiles($request->attachments, 'warranty_repair_contracts');
                $results[] = $object->attachments;
                $object->attachments = join(', ', $results);
                $object->save();
            }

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

            if ($object->status == WrServiceContract::CHO_DUYET || $object->status == WrServiceContract::DANG_TAO) {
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

                if ($object->status == WrServiceContract::CHO_DUYET) {
                    $auth = auth()->user()->info;
                    $department_employee_ids = EmployeeManageDepartment::query()
                        ->where('department_id', $auth->department_id)
                        ->pluck('employee_id')
                        ->toArray();

                    foreach ($department_employee_ids as $department_employee_id) {
                        $url = route('WarrantyRepairContracts.show', $object->id, false);
                        $content = "Bạn có một hợp đồng dịch vụ sửa chữa mới cần duyệt từ " . Auth::user()->fullname;
                        NotificationHelper::sendNotify($department_employee_id, $url, $content);
                    }
                }
            }

            if ($object->status == WrServiceContract::CO_HIEU_LUC) {
                $url = route('WarrantyRepairContracts.show', $object->id, false);
                $content = "Hợp đồng dịch vụ SC - BH ". $object->code ." đã được duyệt bởi " . Auth::user()->fullname;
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

    public function reception(WarrantyRepairServiceContractStoreRequest $request, $id)
    {
        $object = WrServiceContract::findOrFail($id);
        $storeData = [
            'department_reception_id' => $request->department_reception_id,
        ];
        DB::beginTransaction();
        try {
            /** @var WrServiceContract $object */
            $object->fill($storeData);
            $object->save();
            if ($object->status == WrServiceContract::CO_HIEU_LUC) {
                $url = route('WrAssignTasks.create') . '?wr_service_contract_id='.$object->id;
                NotificationHelper::sendNotifyWithDepartment('Tạo phiếu giao việc', $url, 'Bạn có 1 yêu cầu tạo phiếu giao việc cần xử lý', $request->department_reception_id);
            }

            DB::commit();
            return $this->responseSuccess($object);
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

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

        return redirect()->back();
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function finishContract($id)
    {
        $object = WrServiceContract::findOrFail($id);
        if (!$object->canFinishContract()) {
            return $this->responseErrors('Không có quyền!');
        }
        $additional_annexes = $object->addition_annexes;
        $annexes = $object->annexes;

        foreach ($additional_annexes as $additional_annexe) {
            $additional_annexe->status = WrServiceContract::DONG_HOP_DONG;
            $additional_annexe->save();
        }

        foreach ($annexes as $annexe) {
            $annexe->status = WrServiceContract::DONG_HOP_DONG;
            $annexe->save();
        }

        $object->status = WrServiceContract::DONG_HOP_DONG;
        $object->save();

        // cập nhật trạng thái về báo giá
        // $wr_service_quotation = $object->wr_service_quotation;
        // $wr_service_quotation->status = WrServiceQuotation::STATUS_FINISHED;
        // $wr_service_quotation->save();

        return $this->responseSuccess('Thao tác thành công!');
    }

    /**
     * @return \Illuminate\Http\RedirectResponse
     */
    public function unApproveContract($id, Request $request)
    {
        $object = WrServiceContract::findOrFail($id);
        if (!$object->canUnApproveContract()) {
            return $this->responseErrors('Không có quyền!');
        }

        $rule = [
            'note' => 'required',
        ];

        $validator = Validator::make($request->all(), $rule);
        if ($validator->fails()) {
            return $this->responseErrors('Thao tác thất bại!', $validator->errors());
        }

        $object->status = WrServiceContract::KHONG_DUYET;
        $object->save();
        ContractApproveHistoryService::saveLogApprove($object->id, WrServiceContract::class, $request->note,
                    ContractApproveHistory::KHONG_DUYET);

        return $this->responseSuccess('Thao tác thành công!');
    }

    public function supportAccounting($id)
    {
        $contract = WrServiceContract::getForShow($id);
        $contract->getLogApproves($contract->id, WrServiceContract::class);
        $supportAccountingService = new WarrantyRepairSupportAccountingService();
        $support_accounting = $supportAccountingService->getAccountingInfo($contract);
        $isPreview = $contract->status != WrServiceContract::CHO_DUYET;
        $company_id = $contract->employee_create->info->company_id;
        $title = 'Hỗ trợ hạch toán';
        $support_accounting['type'] = $contract->type;

        return view('customercare.warranty_repair_contracts.accounting.index', compact(['contract', 'support_accounting', 'isPreview', 'title', 'company_id']));
    }


    /**
     * @param $id
     * @param WrContractApproveRequest $request
     * @param WarrantyRepairSupportAccountingService $warrantyRepairSupportAccountingService

     * @return JsonResponse
     */
    public function approve(
        $id,
        WrContractApproveRequest $request,
        WarrantyRepairSupportAccountingService $warrantyRepairSupportAccountingService

    ): JsonResponse
    {
        /** @var WrServiceContract $contract */
        $contract = WrServiceContract::query()->findOrFail($id);
        if (!$contract->canTranferApprove()) {
            return $this->responseErrors('Bạn không có quyền duyệt hiệu lực hợp đồng này!');
        }
        $data = $request->only([
            'price',
            'extra',
            'after_extra',
            'discount',
            'discount_by_price',
            'after_discount',
            'after_discount_price',
            'quota_discount',
            'discount_on_contract',
            'before_vat',
            'total_vat',
            'total_after_vat',
            'net_price',
            'cost_for_market_cost',
            'market_cost_percent',
            'market_cost',
            'discount_rate_before_vat',
            'discount_rate_before_vat_percent',
            'contract_tndn',
            'tndn_percent_config',
            'cost_price',
            'cost_price_vat',
            'cost_price_after_vat',

            'remaining_quota',
            'commission_sale',
            'business_expense',
            'contingency_expense',
            'contingency_expense_percent',
            'gross_profit',
            'gross_profit_final',
            'total_contract_received',

            'source_of_capital',
            'department_main',
            'departments_support',
            'total_contract_execution_costs',
            'contract_execution_costs',
            'contract_performance_bonus',
            'contract_performance_bonus_before_vat',
                    ]);

        DB::beginTransaction();
        try {
            $current_user = auth()->user();
            if ($request->approver_id) {
                $contract->approver_id = $request->approver_id;
            } else {
                $contract->status = $request->status;
                $contract->comment = $request->note;
                $contract->approved_time = Carbon::now();
                $contract->approver_id = $current_user->id;
            }

            if ($contract->status == WrServiceContract::CO_HIEU_LUC || $contract->status == WrServiceContract::CHO_DUYET) {
                $contract->over_date = $request->over_date;
                $contract->save();
                $warrantyRepairSupportAccountingService->calculate($contract, $data, $contract->status == WrServiceContract::CO_HIEU_LUC);
            } elseif ($contract->status == WrServiceContract::DANG_TAO) {
                $contract->approver_id = null;
                $contract->support_accounting()->update(['status' => 0]);
            }
            $contract->save();

            if ($contract->status == WrServiceContract::CO_HIEU_LUC) {
                ContractApproveHistoryService::saveLogApprove($contract->id, WrServiceContract::class, $request->note,
                    ContractApproveHistory::DUYET);
                $url = route("WarrantyRepairContracts.show", $contract->id, false);
                $content = $current_user->fullname . " đã duyệt hiệu lực hợp đồng của bạn.";
            } elseif ($contract->status == WrServiceContract::CHO_DUYET) {
                ContractApproveHistoryService::saveLogApprove($contract->id, WrServiceContract::class, $request->note,
                    ContractApproveHistory::CHUYEN_DUYET);
                $url = route("WarrantyRepairContracts.supportAccounting", $contract->id, false);
                $content = "Bạn có một hợp đồng cần duyệt hiệu lực từ " . $current_user->fullname;
            } else {
                ContractApproveHistoryService::saveLogApprove($contract->id, WrServiceContract::class, $request->note,
                    ContractApproveHistory::KHONG_DUYET);
                $url = route("WarrantyRepairContracts.edit", $contract->id, false);
                $content = $current_user->fullname . " không duyệt hiệu lực hợp đồng của bạn.";
            }
            NotificationHelper::sendNotify($request->approver_id ?: $contract->created_by, $url, $content);
            if ($contract->status == WrServiceContract::CO_HIEU_LUC) {
                $url = route('WrAssignTasks.create') . '?wr_service_contract_id='.$contract->id;
                NotificationHelper::sendNotifyWithDepartment('Tạo phiếu giao việc', $url, 'Bạn có 1 yêu cầu tạo phiếu giao việc cần xử lý', $contract->department_reception_id);
            }
            DB::commit();
            return $this->responseSuccess("Thành công!");
        } catch (Exception $e) {
            DB::rollBack();
            Log::error($e);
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
        $object->status = WrServiceContract::DANG_TAO;
        $object->approver_id = null;
        $object->comment = $request->comment;
        $object->save();

        $current_user = auth()->user();
        $url = route("WarrantyRepairContracts.edit", $object->id, false);
        $content = $current_user->fullname . " không duyệt hiệu lực hợp đồng của bạn.";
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
        $url = route("WarrantyRepairContracts.choiceReceptionDepartment", $object->id, false);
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

            $template = fillReport($object->template, $data);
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
        $object = WrServiceContract::getForAdditionAnnex($id);
        if (!$object->canAdditionAnnex()) {
            return $this->responseErrors('Không có quyền!');
        }
        $object->parent_code = $object->code;
        $object->parent_id = $object->id;
        $arr = [
            'wr_service_quotation_id',
            'wr_service_quotation_code',
            'market_cost',
            'merchandise_discount',
            'work_repair_discount',
            'service_repair_discount',
            'item_repair_discount',
            'work_maintain_discount',
            'item_maintain_discount',
        ];
        foreach ($arr as $item) {
            $object[$item] = '';
        }

        return $this->responseSuccess($object);
    }

    public function getForAnnex($id) {
        $object = WrServiceContract::getForAnnex($id);
        if (!$object->canAnnex()) {
            return $this->responseErrors('Không có quyền!');
        }
        $object->parent_id = $object->id;
        $object->parent_code = $object->code;
        return $this->responseSuccess($object);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function getDataForBillPaymentRequest(Request $request, $id)
    {
        /** @var WrServiceContract $contract */
        $contract = WrServiceContract::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by', 'customer_id')->first();

        $contract->contract_created_by = $contract->employee_create->info->fullname;
        list($status, $message, $data) = $contract->getDataForBillPaymentRequest($request->type, $request);
        $contract->payment_money = $data;

        if (!$status) {
            return $this->responseErrors($message);
        }
        return $this->responseSuccess($contract);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function getDataAssignTask(Request $request, $id) {
        $object = WrServiceContract::findOrFail($id);
        if (!$object->canAssignTask()) {
            return $this->responseErrors('Không có quyền!');
        }
        $object = WrServiceContract::getForAssignTask($id);
        $object['wr_service_contract_id'] = $object['id'];
        $object['wr_service_contract_code'] = $object['code'];

        return $this->responseSuccess($object);
    }

    public function deleteFile(Request $request, $id) {
        $json = new stdClass();
        $req = WrServiceContract::findOrFail($id);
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
        $object = WrServiceContract::findOrFail($id);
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
                $results = $s3Client->putFiles($request->attachments, 'warranty_repair_contracts');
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

    public function getDataForWarehousePrepick(Request $request, $id)
    {
        $json = new stdClass();
        $object = WrServiceContract::findOrFail($id);
        if (!$object->canProductPrepick()) {
            $json->success = false;
            $json->message = "Không thể xuất giữ cho hợp đồng này";
        }
        $json->success = true;
        $json->data = $object->data_for_warehouse_prepick;
        return Response::json($json);
    }

    public function exportList(Request $request) {
        $objects = WrServiceContract::searchByFilter($request)->get();

        if (count($objects) < 3000) {
            $printService = new WrServiceContract();
            $result = $printService->getDataForExport($objects, $request);

            return (new FirmContractExportExcel())
                ->forData($result)
                ->download('danh_sach_hop_dong_sua_chua_bao_duong.xlsx');
        } else {
            $user = auth()->user();
            WarrantyRepairContractExportMailJob::dispatch($user, $objects, $request);
            $message = array(
                "message" => "Danh sách hợp đồng sửa chữa - bảo dưỡng sẽ được gửi về mail sau ít phút!",
                "alert-type" => "success"
            );
            return redirect()->back()->with($message);
        }
    }
}

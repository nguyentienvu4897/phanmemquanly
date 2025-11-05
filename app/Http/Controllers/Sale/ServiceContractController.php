<?php

namespace App\Http\Controllers\Sale;

use App\Contract;
use App\Employee;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\SupportAccountingChangeApproverRequest;
use App\Http\Requests\Sale\SupportAccountingRequest;
use App\Http\Requests\Sale\ValidApproveAcceptRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Cost;
use App\Model\Common\CompanyAccount;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\ContractAccounting;
use App\Model\Sale\ContractApproveHistory;
use App\Model\Sale\ContractCost;
use App\Model\Sale\Customer;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\SaleOrder;
use App\Model\Sale\Service;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\ServiceContract as ThisModel;
use App\Model\Sale\ServiceContractAccounting;
use App\Model\Sale\ServiceContractCost;
use App\Model\Sale\ServiceContractHasQuotation;
use App\Model\Sale\ServiceContractItem;
use App\Model\Sale\ServiceContractItemProduct;
use App\Model\Sale\ServiceContractPayment;
use App\Model\Sale\ServiceQuotation;
use App\Model\Sale\SupportAccounting;
use App\Services\Sale\ContractApproveHistoryService;
use App\Services\Sale\ContractService;
use App\Services\Sale\PrintSupportAccountingService;
use App\Services\Sale\SupportAccountingService;
use Auth;
use Carbon\Carbon;
use DB;
use FastPDF;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Redis;
use Illuminate\Validation\Rule;
use League\Flysystem\Exception;
use Response;
use Spatie\Permission\Models\Role;
use stdClass;
use Validator;
use Yajra\DataTables\DataTables;
use App\Model\Sale\ServiceQuotationItemProduct;
use App\Model\Sale\ServiceQuotationItem;

class ServiceContractController extends Controller
{
    use ResponseTrait;

    protected $view = 'sale.service_contracts';

    public function index(Request $request)
    {
        $type = $request->type ?: 'index';
        return view($this->view . '.index', compact(['type']));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $isBoss = Auth::user()->isRole('Giám đốc');
        $objects = ThisModel::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('code', function ($object) {
                if ($object->type == ServiceContract::HOP_DONG) {
                    return '<a href="' . route('serviceContract.show', $object->id) . '" title="Xem hợp đồng">' . $object->code . '</a>';
                } else {
                    return '<a href="' . route('ServiceContractAdditionAnnex.show', $object->id) . '" title="Xem phụ lục">' . $object->code . '</a>';
                }
            })
            ->editColumn('created_at', function ($object) {
                if ($object->created_at) {
                    return Carbon::parse($object->created_at)->format("d/m/Y - H:i");
                } else {
                    return '';
                }
            })
            ->editColumn('approved_date', function ($object) {
                if ($object->approved_date) {
                    return Carbon::parse($object->approved_date)->format("d/m/Y");
                } else {
                    return '';
                }
            })
            ->editColumn('valid_date', function ($object) {
                if ($object->status == 6 && $object->valid_date) {
                    return Carbon::parse($object->valid_date)->format("d/m/Y");
                } else {
                    return '';
                }
            })
            ->editColumn('customer_id', function ($object) {
                return $object->customer ? $object->customer->code . ' - ' . $object->customer->fullname : '';
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('approver', function ($object) {
                return $object->approver->fullname;
            })
            ->editColumn('valid_approver', function ($object) {
                return $object->valid_approver ? $object->valid_approver->fullname : '';
            })
            ->editColumn('payed_cost', function ($object) {
                return formatCurrency($object->payed_cost);
            })
            ->editColumn('department_name', function ($object) {
                return $object->employee_create->info->department->name ?? null;
            })
            ->editColumn('created_by', function ($object) {
                return $object->employee_create->fullname;
            })
            ->editColumn('parent_contract', function ($object) {
                return $object->parent_contract->code ?? null;
            })
            ->editColumn('status', function ($object) {
                return getStatus($object->status, ServiceContract::STATUSES);
            })
            ->addColumn('action', function ($object) use ($isBoss) {
                $result = '<div class="btn-group btn-action">
                <button class="btn btn-info btn-sm dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class = "fa fa-cog"></i>
                </button>
                <div class="dropdown-menu">';
                if ($object->type == ServiceContract::HOP_DONG) {
                    $result = $result . '<a href="' . route('serviceContract.print', $object->id) . '" title="In hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In hợp đồng</a> ';
                    $result = $result . '<a href="' . route('serviceContract.printCheckList', $object->id) . '" title="In checklist" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In checklist</a> ';
                    if (in_array($object->status, [6, 8, 9])) {
                        $result = $result . '<a href="' . route('serviceContract.printShortAccounting', $object->id) . '" title="In hạch toán - rút gọn" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In hạch toán - rút gọn</a> ';
                        $result = $result . '<a href="' . route('serviceContract.printAccounting', $object->id) . '" title="In hạch toán" class="dropdown-item"><i class ="fa fa-angle-right"></i>   In hạch toán</a> ';
                    }

                    if ($object->canEdit()) {
                        $result = $result . ' <a href="' . route('serviceContract.edit', $object->id) . '" title="Chỉnh sửa hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa hợp đồng</a>';
                        $result = $result . ' <a href="' . route('serviceContract.delete', $object->id) . '" title="Xóa hợp đồng" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa hợp đồng</a>';
                        $result = $result . ' <a href="' . route('serviceContract.requestApprove', $object->id) . '" title="Gửi duyệt" class="dropdown-item confirm"><i class ="fa fa-angle-right"></i>   Gửi duyệt</a>';
                    }
                    if ($object->canProductPrepick()) {
                        $result = $result . ' <a href="' . route('productPrepickRequest.create') . '?service_contract=' . $object->id . '" title="Tạo phiếu yêu cầu xuất giữ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất giữ</a>';
                    }
                    if ($object->canProductExport()) {
                        $result = $result . ' <a href="' . route('productExportRequest.create') . '?service_contract=' . $object->id . '" title="Tạo phiếu yêu cầu xuất hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất hàng</a>';
                        $result = $result . ' <a href="' . route('borrowSellRequest.create') . '?service_contract=' . $object->id . '" title="Tạo phiếu yêu cầu xuất bán hàng mượn" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất bán hàng mượn</a>';
                        $result = $result . ' <a href="' . route('serviceExportRequest.create') . '?service_contract=' . $object->id . '" title="Yêu cầu làm dịch vụ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu làm dịch vụ</a>';
                        $result = $result . ' <a href="' . route('serviceAccountingRequest.create') . '?service_contract=' . $object->id . '" title="Yêu cầu làm dịch vụ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí</a>';
                        if ($object->canRequestAccountingDelivery()) {
                            $result = $result . ' <a href="' . route('serviceAccountingRequest.create') . '?service_contract=' . $object->id . '&delivery_cost=true" title="Yêu cầu hạch toán chi phí" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí vận chuyển</a>';
                        }
                    }
                    if ($object->canValidApproveForm()) {
                        $result = $result . ' <a href="' . route('serviceContract.validApprove', $object->id) . '" title="Duyệt hiệu lực" class="dropdown-item" data-id="' . $object->id . '"><i class ="fa fa-angle-right"></i>   Duyệt hiệu lực</a>';
                    }
                    if ($object->canRequestValidApprove()) {
                        // với những hợp đồng không phải là đơn hàng thì mới có gửi duyệt hiệu lực
                        if(! $object->is_order) {
                            $result = $result . ' <a href="javascript:void(0)" title="Gửi duyệt hiệu lực" class="dropdown-item valid-date" data-id="' . $object->id . '"><i class ="fa fa-angle-right"></i>   Gửi duyệt hiệu lực</a>';
                        }
                    }
                    if ($object->status != 6 && $object->status != 1) {
                        $result = $result . ' <a href="' . route('supportAccounting.preview', $object->id) . "?type=service_contract" . '" title="Xem hỗ trợ hạch toán""><i class ="fa fa-angle-right"></i>   Xem hỗ trợ hạch toán</a>';
                    }

                    if ($object->canApprove()) {
                        $result = $result . ' <a href="' . route('serviceContract.approve', $object->id) .'" title="Duyệt" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Duyệt</a>';
                    }

                    if ($object->canManagePayment()) $result = $result . ' <a href="' . route('serviceContract.paymentManage', $object->id) . '" title="Quản lý hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i> Quản lý hợp đồng</a>';
                    if ($object->canAnnex()) $result = $result . ' <a href="' . route('ServiceContractAnnex.create') . '?service_contract_id=' . $object->id . '" title="Lập phụ lục giảm" class="dropdown-item"><i class ="fa fa-angle-right"></i> Lập phụ lục giảm</a>';
                    if ($object->canAdditionAnnex()) $result = $result . ' <a href="' . route('ServiceContractAdditionAnnex.create') . '?service_contract_id=' . $object->id . '" title="Lập phụ lục bổ sung" class="dropdown-item"><i class ="fa fa-angle-right"></i> Lập phụ lục bổ sung</a>';
                } else if ($object->type == ServiceContract::PL_BO_SUNG) {
                    if ($object->canEdit()) $result = $result . ' <a href="' . route('ServiceContractAdditionAnnex.edit', $object->id) . '" title="Sửa" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Sửa</a>';
                    if ($object->canDelete()) $result = $result . ' <a href="' . route('ServiceContractAdditionAnnex.delete', $object->id) . '" title="Xóa" class="dropdown-item delete"><i class ="fa fa-angle-right"></i>   Xóa</a>';
                    if ($object->canProductPrepick()) {
                        $result = $result . ' <a href="' . route('productPrepickRequest.create') . '?service_contract=' . $object->id . '" title="Tạo phiếu yêu cầu xuất giữ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất giữ</a>';
                    }
                    if ($object->canValidApproveForm()) {
                        $result = $result . ' <a href="' . route('ServiceContractAdditionAnnex.validApprove', $object->id) . '" title="Duyệt hiệu lực" class="dropdown-item" data-id="' . $object->id . '"><i class ="fa fa-angle-right"></i>   Duyệt hiệu lực</a>';
                    }
                    if ($object->canRequestValidApprove()) {
                        $result = $result . ' <a href="javascript:void(0)" title="Gửi duyệt hiệu lực" class="dropdown-item valid-date" data-id="' . $object->id . '"><i class ="fa fa-angle-right"></i>   Gửi duyệt hiệu lực</a>';
                    }

                    if ($object->canProductExport()) {
                        $result = $result . ' <a href="' . route('productExportRequest.create') . '?service_contract=' . $object->id . '" title="Tạo phiếu yêu cầu xuất hàng" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất hàng</a>';
                        $result = $result . ' <a href="' . route('borrowSellRequest.create') . '?service_contract=' . $object->id . '" title="Tạo phiếu yêu cầu xuất bán hàng mượn" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu xuất bán hàng mượn</a>';
                        $result = $result . ' <a href="' . route('serviceExportRequest.create') . '?service_contract=' . $object->id . '" title="Yêu cầu làm dịch vụ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu làm dịch vụ</a>';
                        $result = $result . ' <a href="' . route('serviceAccountingRequest.create') . '?service_contract=' . $object->id . '" title="Yêu cầu làm dịch vụ" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí</a>';

                        if ($object->canRequestAccountingDelivery()) {
                            $result = $result . ' <a href="' . route('serviceAccountingRequest.create') . '?service_contract=' . $object->id . '&delivery_cost=true" title="Yêu cầu hạch toán chi phí" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Yêu cầu hạch toán chi phí vận chuyển</a>';
                        }
                    }

                    if ($object->canApprove()) {
                        $result = $result . ' <a href="' . route('ServiceContractAdditionAnnex.approver', $object->id) .'" title="Duyệt" class="dropdown-item"><i class ="fa fa-angle-right"></i>   Duyệt</a>';
                    }

                    if ($object->canManagePayment()) $result = $result . ' <a href="' . route('serviceContract.paymentManage', $object->id) . '" title="Quản lý hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i> Quản lý hợp đồng</a>';

                    if ($object->canAnnex()) $result = $result . ' <a href="' . route('ServiceContractAnnex.create') . '?service_contract_id=' . $object->id . '" title="Lập phụ lục giảm" class="dropdown-item"><i class ="fa fa-angle-right"></i> Lập phụ lục giảm</a>';
                }

                if ($object->canLiquidationRecord()) {
                    $result = $result . ' <a href="' . route('liquidationRecord.create',
                            ['service_contract_id' => $object->id]) . '" title="Biên bản thanh lý HĐ" class="dropdown-item"><i class ="fa fa-angle-right"></i> Biên bản thanh lý HĐ</a>';
                }
                if ($object->canSettlementContract()) {
                    $result = $result . ' <a href="' . route('settlementContract.create',
                            ['service_contract_id' => $object->id]) . '" title="Quyết toán hợp đồng" class="dropdown-item"><i class ="fa fa-angle-right"></i> Quyết toán hợp đồng</a>';
                }
                return $result . '</div></div>';
            })
            ->rawColumns(['code', 'status', 'action'])
            ->addIndexColumn()
            ->make(true);
    }

    public function create()
    {
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getServiceContractTemplates())->select(['id', 'template', 'name'])->get();
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->with(['currency'])->get();

        $department_main = auth()->user()->info->department;
        $department_main->department_id = $department_main->id;
        $department_main->employees = [
            [
                'employee_id' => Auth::user()->id,
                'employee_code' => auth()->user()->info->code,
                'employee_name' => auth()->user()->info->fullname,
                'is_current_user' => true,
                'contribution_rate' => 100
            ]
        ];
        $departments_support = [
            ["department_id" => null, "employees" => []],
            ["department_id" => null, "employees" => []],
        ];

        return view($this->view . '.create', compact(['templates', 'accounts', 'department_main', 'departments_support']));
    }

    public function store(Request $request)
    {
        $count = 1;
        if (ThisModel::whereYear('created_at', date('Y'))->count() > 0) {
            $count = ThisModel::whereYear('created_at', date('Y'))->max('count') + 1;
        }
        $request->request->set('code', generateContractCode($count, $request->code_input, "", "service_contract"));
        $rule = [
            'approver_id' => 'required|exists:employees,id',
            'approver_role_id' => 'required|exists:roles,id',
            'company_account_id' => 'required|exists:company_accounts,id',
            'code' => 'required|max:255|unique:contracts',
            'code_input' => 'required|max:20',
            'quotation_ids' => 'required|array|min:1',
            'quotation_ids.*' => 'required|exists:service_quotations,id',
            'identity_card_number' => 'required|max:255|regex:/^[\d\-]{9,}$/',
            'identity_card_place' => 'nullable|max:255',
            'identity_card_date' => 'nullable|date',
            'customer_contact_name' => 'nullable|max:255',
            'customer_contact_phone' => 'nullable|max:255',
            'contact_address' => 'nullable|max:255',
            'vat_extra_cost_percent' => 'required|min:0|max:99',
            'commission_cost_percent' => 'required|min:0|max:99',

            'items' => 'nullable|array|min:1',
            'items.*.quotation_item_id' => 'required|exists:service_quotation_items,id',
            'items.*.products' => 'nullable',

            'products' => 'nullable|array|min:0',
            'products.*.quotation_item_product_id' => 'required|exists:service_quotation_item_products,id',
            'products.*.extra_cost' => 'nullable|numeric|min:0|max:999999999999',

            'contract_products' => 'nullable|array|min:0',
            'contract_products.*.quotation_item_product_id' => 'required|exists:service_quotation_item_products,id',
            'contract_products.*.extra_cost' => 'nullable|numeric|min:0|max:999999999999',

            'costs' => 'nullable|array|min:0',
            'costs.*.cost_id' => 'required|exists:costs,id',
            'costs.*.total_price' => 'required|numeric|min:0|max:999999999999',

            'payments' => 'required|array|min:1',
            'payments.*.percent' => 'required|numeric|min:0|max:100',
            'payments.*.amount' => 'required|numeric|min:0|max:999999999999',

            'customer_deputy_id' => [
                Rule::requiredIf($request->customer_type == 2),
            ],
            'deputy_name' => [
                Rule::requiredIf($request->customer_type == 2),
            ],
            'deputy_role' => [
                Rule::requiredIf($request->customer_type == 2),
            ],
            'template' => 'required',
            'contract_type' => 'required',
            'note' => 'nullable|max:255',

            'department_main' => 'required',
            'department_main.employees' => 'required',
            'department_main.employees.*.employee_id' => 'required|exists:employees,id',
            'department_main.employees.*.contribution_rate' => 'required|min:1',

            'departments_support' => 'nullable',
            'departments_support.*.department_id' => 'nullable|exists:departments,id',
            'departments_support.*.employees' => 'nullable',
            'departments_support.*.employees.*.employee_id' => 'required|exists:employees,id',
            'departments_support.*.employees.*.contribution_rate' => 'required|min:1',
        ];

        $translate = [
            'approver_id.required' => 'Bắt buộc phải nhập',
            'approver_role_id.required' => 'Bắt buộc phải chọn',
            'approver_role_id.exists' => 'Không tồn tại',
            'company_account_id.required' => 'Bắt buộc phải chọn',
            'company_account_id.exists' => 'Không tồn tại',
            'code.required' => 'Bắt buộc phải nhập',
            'code.unique' => 'Mã đã tồn tại trên hệ thống',
            'code_input.required' => 'Bắt buộc phải nhập',
            'code_input.max' => 'Nhập tối đa 20 ký tự',
            'identity_card_number.required' => 'Bắt buộc phải nhập',
            'identity_card_number.max' => 'Không hợp lệ',
            'identity_card_number.regex' => 'Không hợp lệ',
            'identity_card_date.date' => 'Không hợp lệ',
            'identity_card_place.max' => 'Không hợp lệ',
            'deputy_name.required' => 'Bắt buộc phải nhập',
            'deputy_role.required' => 'Bắt buộc phải nhập',
            'quotation_ids.required' => 'Bắt buộc phải nhập',
            'quotation_ids.array' => 'Không hợp lệ',
            'quotation_ids.min' => 'Bắt buộc phải nhập',
            'quotation_ids.*.required' => 'Bắt buộc phải nhập',
            'quotation_ids.*.exists' => 'Không tồn tại',
            'customer_contact_name.max' => 'Không hợp lệ',
            'customer_contact_phone.max' => 'Không hợp lệ',
            'contact_address.max' => 'Không hợp lệ',

            'products.array' => 'Không hợp lệ',
            'products.*.extra_cost.min' => 'Không hợp lệ',
            'products.*.extra_cost.max' => 'Không hợp lệ',
            'products.*.extra_cost.not_in' => 'Không hợp lệ',
            'products.*.extra_cost.numeric' => 'Không hợp lệ',

            'costs.*.total_price.required' => 'Bắt buộc phải nhập',

            'payments.required' => 'Không hợp lệ',
            'payments.*.deadline.required' => 'Bắt buộc nhập',
            'payments.*.deadline.date' => 'Không hợp lệ',
            'payments.*.deadline.after_or_equal' => 'Phải lớn hơn hoặc bằng ngày hiện tại',
            'payments.*.amount.required' => 'Bắt buộc nhập',
            'payments.*.amount.numeric' => 'Không hợp lệ',
            'payments.*.amount.min' => 'Không hợp lệ',
            'payments.*.amount.max' => 'Không hợp lệ',
            'payments.*.percent.required' => 'Bắt buộc nhập',
            'payments.*.percent.numeric' => 'Không hợp lệ',
            'payments.*.percent.min' => 'Không hợp lệ',
            'payments.*.percent.max' => 'Không hợp lệ',
            'template.required' => 'Bắt buộc phải nhập',
            'contract_type.required' => 'Bắt buộc phải nhập',
            'note.max' => 'Nhập tối đa 255 ký tự',
            'customer_deputy_id.required' => 'Bắt buộc phải chọn'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );
        $this->validateDiscount($validate);

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo hợp đồng thất bại!";
            return Response::json($json);
        }

        if (!$this->validateQuotations($request->quotation_ids)) {
            $json->success = false;
            $json->message = "Có báo giá không hợp lệ";
            return Response::json($json);
        }

        $quotation = ServiceQuotation::findOrFail($request->quotation_ids[0]);

        $customer = Customer::findOrFail($quotation->customer_id);
        if ($customer->status == 0) {
            $json->success = false;
            $json->message = "Khách hàng đã bị khóa!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $company = Auth::user()->info->company;
            $approver_role = Role::findOrFail($request->approver_role_id);
            $company_account = CompanyAccount::findOrFail($request->company_account_id);
            $status = $request->status == 3 ? 3 : 2;
            $object = new ThisModel();
            $object->code = $request->code;
            $object->count = $count;

            $object->price_type = $quotation->price_type;
            $object->gara_name = $quotation->gara_name;
            $object->customer_mobile = $quotation->customer_mobile;
            $object->customer_short_name = $quotation->customer_short_name;
            $object->customer_fax = $quotation->customer_fax;

            $object->customer_id = $request->customer_id;
            $object->customer_name = $request->customer_name;
            $object->customer_type = $request->customer_type;
            $object->identity_card_number = $request->identity_card_number;
            $object->identity_card_date = $request->identity_card_date;
            $object->identity_card_place = $request->identity_card_place;
            $object->deputy_name = $request->deputy_name ? $request->deputy_name : $quotation->customer_name;
            $object->deputy_role = $request->deputy_role;
            $object->customer_deputy_id = $request->customer_deputy_id;
            $object->account_number = $request->account_number;
            $object->account_name = $request->account_name;
            $object->bank_name = $request->bank_name;
            $object->bank_province_id = $request->bank_province_id;
            $object->bank_branch = $request->bank_branch;
            $object->customer_contact_name = $request->customer_contact_name;
            $object->customer_contact_phone = $request->customer_contact_phone;
            $object->customer_address = $request->customer_address;
            $object->invoice_export_address = $request->invoice_export_address;
            $object->contact_address = $request->contact_address;
            $object->product_price = $request->product_price;
            $object->work_price = $request->work_price;
            $object->sum_cost = $request->sum_cost;
            $object->total_price = $request->total_price;
            $object->sale_invoice = $request->sale_invoice;
            $object->total_sale_invoice = $request->total_sale_invoice;
            $object->total_extra_cost = $request->total_extra_cost;
            $object->vat_extra_cost_percent = $request->vat_extra_cost_percent;
            $object->vat_extra_cost = $request->vat_extra_cost;
            $object->commission_cost_percent = $request->commission_cost_percent;
            $object->commission_cost = $request->commission_cost ?: 0;
            $object->cost_after_sale = $request->cost_after_sale;
            $object->cost_after_commission = $request->cost_after_commission;
            $object->cost_before_vat = $request->cost_before_vat;
            $object->vat_percent = $request->vat_percent;
            $object->vat_cost = $request->vat_cost;
            $object->payed_cost = $request->payed_cost;
            $object->approver_id = $request->approver_id;
            $object->code_input = $request->code_input;
            $object->status = $status;
            $object->approver_role_id = $request->approver_role_id;
            $object->approver_role = $approver_role->display_name;
            $object->company_account_id = $request->company_account_id;
            $object->company_account_number = $company_account->account_number;
            $object->company_account_name = $company_account->account_name;
            $object->company_bank_name = $company_account->bank_name;
            $object->company_bank_branch = $company_account->bank_branch;
            $object->company_name = $company->name;
            $object->company_phone = $company->phone;
            $object->company_address = $company->address;
            $object->company_tax_code = $company->tax_code;
            $object->contract_type = $request->contract_type;
            $object->template = $request->template;
            $object->note = $request->note;
            $object->department_id = Auth::user()->info->department_id;
            $object->department_name = Auth::user()->info->department->name;
            $object->valid_approver_id = $request->approver_id;
            $object->is_order = (bool)$request->is_order;

            $object->delivery_cost_discount_percent = $request->delivery_cost_discount_percent;
            $object->delivery_cost_discount = $request->delivery_cost_discount;
            $object->delivery_cost = $request->delivery_cost;
            $object->delivery_cost_extra = $request->delivery_cost_extra;
            $object->delivery_after_annex_discount = $object->delivery_cost + $object->delivery_cost_extra - $object->delivery_cost_discount;
            $object->guarantee = $request->guarantee;

            $object->save();

            $object->quotations()->sync($request->quotation_ids);

            $object->syncItems($request->get('items', []));
            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            $object->syncCosts($costs);
            $object->syncContractProducts($request->get('contract_products', []));
            $object->syncPayments($request->payments);

            $rsl = $object->syncImplement($request, ServiceContract::class);
            if ($rsl == false) {
                return $this->responseErrors("Tổng % hưởng phải đủ 100%", ["departments_support" => []]);
            }

            $message = '';

            if ($status == 2) {
                $notification = new Notification();

                $notification->url = route("serviceContract.approve", $object->id, false);
                $notification->content = "Bạn có một hợp đồng dịch vụ mới cần duyệt từ " . Auth::user()->fullname;
                $notification->status = 0;
                $notification->receiver_id = $object->approver_id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_" . $object->approver_id, messageFromNotification($notification));
                $message = "Hợp đồng tạo thành công! Hợp đồng cần được duyệt trước khi có hiệu lực, vui lòng theo dõi thông báo";
            }

            if ($status == 3) {
                $message = "Hợp đồng lưu thành công! Hợp đồng cần được gửi duyệt trước khi có hiệu lực";
            }

            DB::commit();
            $json->success = true;
            $json->message = $message;
            return Response::json($json);

        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function update($id, Request $request)
    {
        $rule = [
            'approver_id' => 'required|exists:employees,id',
            'approver_role_id' => 'required|exists:roles,id',
            'company_account_id' => 'required|exists:company_accounts,id',
            'quotation_ids' => 'required|array|min:1',
            'quotation_ids.*' => 'required|exists:service_quotations,id',
            'identity_card_number' => 'required|max:255|regex:/^[\d\-]{9,}$/',
            'identity_card_place' => 'nullable|max:255',
            'identity_card_date' => 'nullable|date',
            'customer_contact_name' => 'nullable|max:255',
            'customer_contact_phone' => 'nullable|max:255',
            'contact_address' => 'nullable|max:255',
            'vat_extra_cost_percent' => 'required|min:0|max:99',
            'commission_cost_percent' => 'required|min:0|max:99',

            'items' => 'nullable|array|min:1',
            'items.*.quotation_item_id' => 'required|exists:service_quotation_items,id',
            'items.*.products' => 'nullable',

            'products' => 'nullable|array|min:0',
            'products.*.quotation_item_product_id' => 'required|exists:service_quotation_item_products,id',
            'products.*.extra_cost' => 'nullable|numeric|min:0|max:999999999999',

            'contract_products' => 'nullable|array|min:0',
            'contract_products.*.quotation_item_product_id' => 'required|exists:service_quotation_item_products,id',
            'contract_products.*.extra_cost' => 'nullable|numeric|min:0|max:999999999999',

            'costs' => 'nullable|array|min:0',
            'costs.*.cost_id' => 'required|exists:costs,id',
            'costs.*.total_price' => 'nullable|numeric|min:0|max:999999999999',

            'payments' => 'required|array|min:1',
            'payments.*.percent' => 'required|numeric|min:0|max:100',
            'payments.*.amount' => 'required|numeric|min:0|max:999999999999',

            'customer_deputy_id' => [
                Rule::requiredIf($request->customer_type == 2),
            ],
            'deputy_name' => [
                Rule::requiredIf($request->customer_type == 2),
            ],
            'deputy_role' => [
                Rule::requiredIf($request->customer_type == 2),
            ],
            'template' => 'required',
            'contract_type' => 'required',
            'note' => 'nullable|max:255',

            'department_main' => 'required',
            'department_main.employees' => 'required',
            'department_main.employees.*.employee_id' => 'required|exists:employees,id',
            'department_main.employees.*.contribution_rate' => 'required|min:1',

            'departments_support' => 'nullable',
            'departments_support.*.department_id' => 'nullable|exists:departments,id',
            'departments_support.*.employees' => 'nullable',
            'departments_support.*.employees.*.employee_id' => 'required|exists:employees,id',
            'departments_support.*.employees.*.contribution_rate' => 'required|min:1',
        ];

        $translate = [
            'approver_id.required' => 'Bắt buộc phải nhập',
            'approver_role_id.required' => 'Bắt buộc phải chọn',
            'approver_role_id.exists' => 'Không tồn tại',
            'company_account_id.required' => 'Bắt buộc phải chọn',
            'company_account_id.exists' => 'Không tồn tại',
            'code.required' => 'Bắt buộc phải nhập',
            'code.unique' => 'Mã đã tồn tại trên hệ thống',
            'code_input.required' => 'Bắt buộc phải nhập',
            'code_input.max' => 'Nhập tối đa 20 ký tự',
            'identity_card_number.required' => 'Bắt buộc phải nhập',
            'identity_card_number.max' => 'Không hợp lệ',
            'identity_card_number.regex' => 'Không hợp lệ',
            'identity_card_date.date' => 'Không hợp lệ',
            'identity_card_place.max' => 'Không hợp lệ',
            'deputy_name.required' => 'Bắt buộc phải nhập',
            'deputy_role.required' => 'Bắt buộc phải nhập',
            'quotation_ids.required' => 'Bắt buộc phải nhập',
            'quotation_ids.array' => 'Không hợp lệ',
            'quotation_ids.min' => 'Bắt buộc phải nhập',
            'quotation_ids.*.required' => 'Bắt buộc phải nhập',
            'quotation_ids.*.exists' => 'Không tồn tại',
            'customer_contact_name.max' => 'Không hợp lệ',
            'customer_contact_phone.max' => 'Không hợp lệ',
            'contact_address.max' => 'Không hợp lệ',

            'products.array' => 'Không hợp lệ',
            'products.*.extra_cost.min' => 'Không hợp lệ',
            'products.*.extra_cost.max' => 'Không hợp lệ',
            'products.*.extra_cost.not_in' => 'Không hợp lệ',
            'products.*.extra_cost.numeric' => 'Không hợp lệ',

            'costs.*.total_price.required' => 'Bắt buộc phải nhập',

            'payments.required' => 'Không hợp lệ',
            'payments.*.deadline.required' => 'Bắt buộc nhập',
            'payments.*.deadline.date' => 'Không hợp lệ',
            'payments.*.deadline.after_or_equal' => 'Phải lớn hơn hoặc bằng ngày hiện tại',
            'payments.*.amount.required' => 'Bắt buộc nhập',
            'payments.*.amount.numeric' => 'Không hợp lệ',
            'payments.*.amount.min' => 'Không hợp lệ',
            'payments.*.amount.max' => 'Không hợp lệ',
            'payments.*.percent.required' => 'Bắt buộc nhập',
            'payments.*.percent.numeric' => 'Không hợp lệ',
            'payments.*.percent.min' => 'Không hợp lệ',
            'payments.*.percent.max' => 'Không hợp lệ',
            'template.required' => 'Bắt buộc phải nhập',
            'contract_type.required' => 'Bắt buộc phải nhập',
            'note.max' => 'Nhập tối đa 255 ký tự',
            'customer_deputy_id.required' => 'Bắt buộc phải chọn'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $this->validateDiscount($validate);

        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if ($validate->fails() || !$object->canEdit()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa hợp đồng thất bại!";
            return Response::json($json);
        }
        $approver_role = Role::findOrFail($request->approver_role_id);
        $company_account = CompanyAccount::findOrFail($request->company_account_id);

        if (!$this->validateQuotations($request->quotation_ids)) {
            $json->success = false;
            $json->message = "Có báo giá không hợp lệ";
            return Response::json($json);
        }

        $quotation = ServiceQuotation::findOrFail($request->quotation_ids[0]);

        $customer = Customer::findOrFail($quotation->customer_id);
        if ($customer->status == 0) {
            $json->success = false;
            $json->message = "Khách hàng đã bị khóa!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $company = Auth::user()->info->company;
            $status = $request->status == 3 ? 3 : 2;

            $object->price_type = $quotation->price_type;
            $object->gara_name = $quotation->gara_name;
            $object->customer_mobile = $quotation->customer_mobile;
            $object->customer_short_name = $quotation->customer_short_name;
            $object->customer_fax = $quotation->customer_fax;

            $object->customer_id = $request->customer_id;
            $object->customer_name = $request->customer_name;
            $object->customer_type = $request->customer_type;
            $object->identity_card_number = $request->identity_card_number;
            $object->identity_card_date = $request->identity_card_date;
            $object->identity_card_place = $request->identity_card_place;
            $object->deputy_name = $request->deputy_name ? $request->deputy_name : $quotation->customer_name;
            $object->deputy_role = $request->deputy_role;
            $object->customer_deputy_id = $request->customer_deputy_id;
            $object->account_number = $request->account_number;
            $object->account_name = $request->account_name;
            $object->bank_name = $request->bank_name;
            $object->bank_province_id = $request->bank_province_id;
            $object->bank_branch = $request->bank_branch;
            $object->customer_contact_name = $request->customer_contact_name;
            $object->customer_contact_phone = $request->customer_contact_phone;
            $object->customer_address = $request->customer_address;
            $object->invoice_export_address = $request->invoice_export_address;
            $object->contact_address = $request->contact_address;
            $object->product_price = $request->product_price;
            $object->work_price = $request->work_price;
            $object->sum_cost = $request->sum_cost;
            $object->total_price = $request->total_price;
            $object->sale_invoice = $request->sale_invoice;
            $object->total_sale_invoice = $request->total_sale_invoice;
            $object->total_extra_cost = $request->total_extra_cost;
            $object->vat_extra_cost_percent = $request->vat_extra_cost_percent;
            $object->vat_extra_cost = $request->vat_extra_cost;
            $object->commission_cost_percent = $request->commission_cost_percent;
            $object->commission_cost = $request->commission_cost ?: 0;
            $object->cost_after_sale = $request->cost_after_sale;
            $object->cost_after_commission = $request->cost_after_commission;
            $object->cost_before_vat = $request->cost_before_vat;
            $object->vat_percent = $request->vat_percent;
            $object->vat_cost = $request->vat_cost;
            $object->payed_cost = $request->payed_cost;
            $object->approver_id = $request->approver_id;
            $object->code_input = $request->code_input;
            $object->status = $status;
            $object->approver_role_id = $request->approver_role_id;
            $object->approver_role = $approver_role->display_name;
            $object->company_account_id = $request->company_account_id;
            $object->company_account_number = $company_account->account_number;
            $object->company_account_name = $company_account->account_name;
            $object->company_bank_name = $company_account->bank_name;
            $object->company_bank_branch = $company_account->bank_branch;
            $object->company_name = $company->name;
            $object->company_phone = $company->phone;
            $object->company_address = $company->address;
            $object->company_tax_code = $company->tax_code;
            $object->contract_type = $request->contract_type;
            $object->template = $request->template;
            $object->note = $request->note;
            $object->department_id = Auth::user()->info->department_id;
            $object->department_name = Auth::user()->info->department->name;
            $object->valid_approver_id = $request->approver_id;
            $object->is_order = (bool)$request->is_order;

            $object->delivery_cost_discount_percent = $request->delivery_cost_discount_percent;
            $object->delivery_cost_discount = $request->delivery_cost_discount;
            $object->delivery_cost = $request->delivery_cost;
            $object->delivery_cost_extra = $request->delivery_cost_extra;
            $object->delivery_after_annex_discount = $object->delivery_cost + $object->delivery_cost_extra - $object->delivery_cost_discount;
            $object->guarantee = $request->guarantee;

            $object->save();

            $object->quotations()->sync($request->quotation_ids);

            $object->syncItems($request->get('items', []));
            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            $object->syncCosts($costs);
            $object->syncContractProducts($request->get('contract_products', []));
            $object->syncPayments($request->payments);

            $rsl = $object->syncImplement($request, ServiceContract::class);
            if ($rsl == false) {
                return $this->responseErrors("Tổng % của tất cả nhân viên trong phòng ban phải đủ 100%", ["departments_support" => []]);
            }

            $message = '';

            if ($status == 2) {
                $notification = new Notification();

                $notification->url = route("serviceContract.approve", $object->id, false);
                $notification->content = "Bạn có một hợp đồng dịch vụ mới cần duyệt từ " . Auth::user()->fullname;
                $notification->status = 0;
                $notification->receiver_id = $object->approver_id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_" . $object->approver_id, messageFromNotification($notification));
                $message = "Hợp đồng tạo thành công! Hợp đồng cần được duyệt trước khi có hiệu lực, vui lòng theo dõi thông báo";
            }

            if ($status == 3) {
                $message = "Hợp đồng lưu thành công! Hợp đồng cần được gửi duyệt trước khi có hiệu lực";
            }

            DB::commit();
            $json->success = true;
            $json->message = $message;
            return Response::json($json);

        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function show($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = ThisModel::getDataForShow($id);
        $data_approve = null;
        if ($object->is_order && $object->status == 2) {
            $data_approve = SupportAccountingService::getAccountingInfo($object, ThisModel::class);
        }

        $object->getLogApproves($object->id, ServiceContract::class);
        $data['log_approves'] = $object->log_approves;

        return view($this->view . '.show', compact(['data', 'object', 'data_approve']));
    }

    public function edit($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->with(['currency'])->get();
        $data = ThisModel::getDataForEdit($object->id);

        $object->getImplements($object->id, ServiceContract::class);
        $data['department_main'] = $object->department_main;
        $data['departments_support'] = $object->departments_support;

        $department_main = $object->department_main;
        $departments_support = $object->departments_support;

        return view($this->view . '.edit', compact(['accounts', 'data', 'object', 'department_main', 'departments_support']));
    }

    // Xóa hợp đồng
    public function delete($id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canEdit()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route('serviceContract.index')->with($message);
        }

        ServiceContractPayment::where('parent_id', $id)->delete();
        ServiceContractItemProduct::where('service_contract_id', $id)->delete();
        ServiceContractHasQuotation::where('service_contract_id', $id)->delete();
        ServiceContractItem::where('parent_id', $id)->delete();
        ServiceContractCost::where('parent_id', $id)->delete();
        $object->delete();

        $message = array(
            "message" => "Xóa hợp đồng thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('serviceContract.index')->with($message);
    }

    public function getExportSummary(Request $request, $id)
    {
        $contract = ServiceContract::findOrFail($id);
        if (!$contract->canView()) return errorResponse("Không thể xem hợp đồng này");
        return successResponse("", $contract->getExportSummary());
    }

    public function getDataForAnnex(Request $request, $id)
    {
        $contract = ServiceContract::findOrFail($id);
        $json = new stdClass();
        if (!$contract->canAnnex()) {
            $json->success = false;
            $json->message = "Không thể chọn hợp đồng này";
        }
        $json->success = true;
        $json->data = ServiceContract::getDataForAnnex($id);
        return Response::json($json);
    }

    public function getDataForAdditionAnnex(Request $request, $id)
    {
        $contract = ServiceContract::findOrFail($id);
        $json = new stdClass();
        if (!$contract->canAdditionAnnex()) {
            $json->success = false;
            $json->message = "Không thể chọn hợp đồng này";
        }
        $json->success = true;
        $json->data = ServiceContract::getDataForAdditionAnnex($id);
        return Response::json($json);
    }

//    public function accept($id, Request $request)
//    {
//        $object = ThisModel::findOrFail($id);
//
//        $json = new stdClass();
//        if (!$object->canApprove()) {
//            $json->success = false;
//            $json->message = "Không có quyền duyệt hợp đồng này!";
//            return Response::json($json);
//        }
//
//        // kiểm tra hợp đồng có Doanh số vượt trội và vượt quá hạn mức
//        if ($request->status == 1 && ContractService::overMaxExtraPricePercent($object)) {
//            return $this->responseErrors("Hợp đồng vượt quá hạn mức Doanh số vượt trội. Vui lòng chuyển duyệt BGD");
//        }
//
//        if ($object->is_order && $request->status == 1) {
//            $request = App::make(ValidApproveAcceptRequest::class);
//            DB::beginTransaction();
//            try {
//                $contract_ = clone $object;
//                SupportAccountingService::calculate($contract_, ServiceContract::class, $request, true);
//
//                $object->approved_date = Carbon::now();
//                $object->valid_comment = $request->comment;
//                $object->status = 6;
//                $object->save();
//
//                $notification = new Notification();
//                $notification->url = route("serviceContract.show", $object->id, false);
//                $notification->content = "Hợp đồng số <b>" . $object->code . "</b> đã có hiệu lực";
//                $notification->status = 0;
//                $notification->receiver_id = $object->created_by;
//                $notification->created_by = Auth::user()->id;
//
//                $notification->save();
//
//                Redis::publish("user_notification_" . $object->created_by, messageFromNotification($notification));
//
//                DB::commit();
//                return $this->responseSuccess($object, "Duyệt hiệu lực thành công!");
//            } catch (Exception $e) {
//                DB::rollBack();
//                return $this->responseErrors($e->getMessage());
//            }
//        }
//
//        $validate = Validator::make(
//            $request->all(),
//            [
//                'comment' => [
//                    Rule::requiredIf($request->status == 3),
//                    'max:255'
//                ],
//                'status' => 'in:1,3'
//            ],
//            [
//                'comment.required' => 'Bắt buộc phải nhập',
//                'comment.max' => 'Nhập tối đa 255 ký tự'
//            ]
//        );
//
//        if ($validate->fails()) {
//            $json->success = false;
//            $json->errors = $validate->errors();
//            $json->message = "Duyệt hợp đồng thất bại!";
//            return Response::json($json);
//        }
//        $object->status = $request->status;
//        if ($request->status == 1) $object->approved_date = Carbon::now();
//        $object->approve_comment = $request->comment;
//        $object->save();
//
//        // lưu log duyệt hợp đồng
//        ContractApproveHistoryService::saveLogApprove($object->id, ServiceContract::class, $request->comment, ContractApproveHistory::DUYET);
//
//        $notification = new Notification();
//        if ($request->status == 1) {
//            if($object->is_order) {
//                $notification->url = route("serviceContract.approve", $object->id, false);
//            } else {
//                $notification->url = route("serviceContract.show", $object->id, false);
//            }
//
//            $notification->content = Auth::user()->fullname . " đã duyệt hợp đồng của bạn.";
//        } else {
//            $notification->url = route("serviceContract.edit", $object->id, false);
//            $notification->content = Auth::user()->fullname . " không duyệt hợp đồng của bạn.";
//        }
//        $notification->status = 0;
//        $notification->receiver_id = $object->created_by;
//        $notification->created_by = Auth::user()->id;
//
//        $notification->save();
//
//        Redis::publish("user_notification_" . $object->created_by, messageFromNotification($notification));
//
//        $json->success = true;
//        $json->message = "Duyệt hợp đồng thành công!";
//        return Response::json($json);
//    }

    public function accept($id, Request $request)
    {
        $object = ThisModel::findOrFail($id);

        $json = new stdClass();
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không có quyền duyệt hợp đồng này!";
            return Response::json($json);
        }

        // kiểm tra hợp đồng có Doanh số vượt trội và vượt quá hạn mức
        if ($request->status == 1 && ContractService::overMaxExtraPricePercent($object)) {
            return $this->responseErrors("Hợp đồng vượt quá hạn mức Doanh số vượt trội. Vui lòng chuyển duyệt BGD");
        }

        if ($object->is_order && $request->status == 1) {
            $request = App::make(ValidApproveAcceptRequest::class);
            DB::beginTransaction();
            try {
                $contract_ = clone $object;
                SupportAccountingService::calculate($contract_, ServiceContract::class, $request, true);

                $object->approved_date = Carbon::now();
                $object->valid_date = Carbon::now();
                $object->valid_comment = $request->comment;
//                $object->status = 1;
                $object->status = 6;
                $object->approver_id = auth()->id();
                $object->valid_approver_id = auth()->id();

                $object->save();

                // lưu log duyệt hợp đồng
                ContractApproveHistoryService::saveLogApprove($object->id, ServiceContract::class, $request->comment, ContractApproveHistory::DUYET);

                $notification = new Notification();
                $notification->url = route("serviceContract.approve", $object->id, false);
                $notification->content = "Hợp đồng số <b>" . $object->code . "</b> đã được duyệt";
                $notification->status = 0;
                $notification->receiver_id = $object->created_by;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_" . $object->created_by, messageFromNotification($notification));

                DB::commit();
                return $this->responseSuccess($object, "Duyệt hợp đồng thành công!");
            } catch (Exception $e) {
                DB::rollBack();
                return $this->responseErrors($e->getMessage());
            }
        }

        $validate = Validator::make(
            $request->all(),
            [
                'comment' => [
                    Rule::requiredIf($request->status == 3),
                    'max:255'
                ],
                'status' => 'in:1,3'
            ],
            [
                'comment.required' => 'Bắt buộc phải nhập',
                'comment.max' => 'Nhập tối đa 255 ký tự'
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Duyệt hợp đồng thất bại!";
            return Response::json($json);
        }

        $contract_ = clone $object;
        SupportAccountingService::calculate($contract_, ServiceContract::class, $request, true);

        $object->status = $request->status;
        if ($request->status == 1) $object->approved_date = Carbon::now();
        $object->approve_comment = $request->comment;
        $object->save();

        $notification = new Notification();
        if ($request->status == 1) {
            // lưu log duyệt hợp đồng
            ContractApproveHistoryService::saveLogApprove($object->id, ServiceContract::class, $request->comment, ContractApproveHistory::DUYET);

            $notification->url = route("serviceContract.approve", $object->id, false);
            $notification->content = Auth::user()->fullname . " đã duyệt hợp đồng của bạn.";
        } else {
            $department_employee_ids = EmployeeManageDepartment::query()
                ->where('department_id', $object->employee_create->info->department_id)
                ->pluck('employee_id')
                ->toArray();

            if ($department_employee_ids) {
                $object->approver_id = $department_employee_ids[0];
                $object->save();
            }

            ContractApproveHistoryService::saveLogApprove($object->id, ServiceContract::class, $request->comment, ContractApproveHistory::KHONG_DUYET);

            $notification->url = route("serviceContract.edit", $object->id, false);
            $notification->content = Auth::user()->fullname . " không duyệt hợp đồng của bạn.";
        }

        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $object->created_by, messageFromNotification($notification));

        $json->success = true;
        $json->message = "Duyệt hợp đồng thành công!";
        return Response::json($json);
    }

    // In
    public function print($id)
    {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = fillReport($object->template, $object->print_data);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    // In checklist
    public function printCheckList($id)
    {

        $object = ThisModel::where('id', $id)->firstOrFail();
        $quotations = $object->quotations;

        $template = '';
        foreach ($quotations as $quotation) {
            $services = $quotation->items->groupBy('service_id');

            foreach ($services as $items) {
                $template_ = ReportTemplate::where('id', ReportTemplate::DANH_MUC_KIEM_TRA_BAO_DUONG)->firstOrFail();
                $template_ = fillReport($template_->template, $quotation->printListServiceMaintain($items));
                $template_ = clearNull($template_);
                $template .= '<br><div class="page-break active"></div>' . $template_;
            }

        }

        return view('print', compact('template'));
    }

    // Xem trước khi duyệt
    public function preview($id)
    {
        $object = ThisModel::where('id', $id)->firstOrFail();
        $json = new stdClass();
        if (!$object->canView()) {
            $json->success = false;
            return Response::json($json);
        }
        $template = fillReport($object->template, $object->print_data);
        $template = clearNull($template);

        $json->success = true;
        $json->data = [
            'template' => $template,
        ];
        return Response::json($json);
    }

    public function changeApprover(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không có quyền chuyển duyệt hợp đồng này!";
            return Response::json($json);
        }

        $validate = Validator::make(
            $request->all(),
            [
                'approver_id' => 'required|exists:employees,id',
                'role_id' => 'required|exists:roles,id',
                'note' => 'required',
            ],
            [
                'approver_id.required' => 'Bắt buộc phải nhập',
                'role_id.required' => 'Bắt buộc phải nhập',
                'role_id.exists' => 'Không tồn tại',
                'note.required' => 'Bắt buộc nhập'
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Chuyển duyệt hợp đồng thất bại!";
            return Response::json($json);
        }

        $new_approver = Employee::find($request->approver_id);
        if (!$new_approver->can('Duyệt hợp đồng')) {
            $json->success = false;
            $json->message = $new_approver->fullname . " không có quyền duyệt hợp đồng!";
            return Response::json($json);
        }

        $approver_role = Role::findOrFail($request->role_id);

        $object->approver_id = $request->approver_id;
        $object->valid_approver_id = $request->approver_id;
        $object->approver_role_id = $request->role_id;
        $object->approver_role = $approver_role->display_name;
        $object->change_approver_note = $request->note;
        $object->save();

        // lưu log chuyển duyệt hợp đồng
        ContractApproveHistoryService::saveLogApprove($object->id, ServiceContract::class, $request->note, ContractApproveHistory::CHUYEN_DUYET, $request->approver_id);

        $notification = new Notification();
        $notification->url = route("serviceContract.show", $object->id, false);
        $notification->content = "Hợp đồng số <b>" . $object->code . "</b> đã được đổi người duyệt";
        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $object->created_by, messageFromNotification($notification));

        $approver_notification = new Notification();
        $approver_notification->url = route("serviceContract.show", $object->id, false);
        $approver_notification->content = "Bạn có một hợp đồng mới cần duyệt từ " . $object->employee_create->fullname;
        $approver_notification->status = 0;
        $approver_notification->receiver_id = $object->approver_id;
        $approver_notification->created_by = $object->created_by;

        $approver_notification->save();

        Redis::publish("user_notification_" . $object->approver_id, messageFromNotification($approver_notification));

        $json->success = true;
        $json->message = "Chuyển duyệt hợp đồng thành công!";
        return Response::json($json);
    }

    // // Xuất excel phụ lục hàng hóa
    // public function exportExtraProductExcel($id) {
    //     $contract = Contract::where('id', $id)->firstOrFail();
    //     // if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
    //     return (new ContractExtraContentProduct)
    //         ->forData($contract->excel_extra_content_product)
    //         ->download('Phu_luc_hang_hoa.xlsx');
    // }

    // // Xuất excel phụ lục
    // public function exportExtraContentExcel(Request $request, $id) {
    //     $contract = Contract::where('id', $id)->firstOrFail();
    //     $index = empty($request->index) ? 0 : $request->index;
    //     // if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
    //     return (new ContractExtraContent)
    //         ->forData($contract->getExcelExtraContent($index))
    //         ->download('Phu_luc_thong_so_ky_thuat.xlsx');
    // }

    // // Xuất excel phụ lục khuyến mãi
    // public function exportExtraPromotionExcel($id) {
    //     $contract = Contract::where('id', $id)->firstOrFail();
    //     // if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
    //     return (new ContractExtraContentPromotion)
    //         ->forData($contract->excel_extra_content_promotion)
    //         ->download('Phu_luc_hang_khuyen_mai.xlsx');
    // }

    // public function printExtraContent(Request $request, $id) {
    //     $contract = Contract::where('id', $id)->firstOrFail();
    //     if (!$contract->canView()) return view('not_found');
    //     $index = empty($request->index) ? 0 : $request->index;
    //     $price = empty($request->price) ? 0 : $request->price;
    //     $template = ReportTemplate::where('id', ReportTemplate::PHU_LUC_TSKT)->firstOrFail();
    //     $template = fillReport($template->template, $contract->getExtraContent($index, $price));
    //     $template = clearNull($template);
    //     return view('print', compact('template'));
    // }

    // public function printExtraContentProduct($id) {
    //     $contract = Contract::where('id', $id)->firstOrFail();
    //     if (!$contract->canView()) return view('not_found');
    //     $template = ReportTemplate::where('id', ReportTemplate::PHU_LUC_HH)->firstOrFail();
    //     $template = fillReport($template->template, $contract->extra_content_product);
    //     $template = clearNull($template);
    //     return view('print', compact('template'));
    // }

    public function requestApprove(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$object->canEdit()) {
            $message = array(
                "message" => "Không có quyền gửi duyệt hợp đồng này!",
                "alert-type" => "warning"
            );
            return redirect()->route('serviceContract.index')->with($message);
        }

        $object->status = 2;

        $object->save();

        $notification = new Notification();
        $notification->url = route("serviceContract.show", $object->id, false);
        $notification->content = "Bạn có một hợp đồng mới cần duyệt từ " . Auth::user()->fullname;
        $notification->status = 0;
        $notification->receiver_id = $object->approver_id;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $object->approver_id, messageFromNotification($notification));

        $message = array(
            "message" => "Gửi duyệt thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('serviceContract.index')->with($message);
    }

    public function paymentManage(Request $request, $id)
    {
        try {
            $service_contract = ThisModel::findOrFail($id);
            if (!$service_contract->canManagePayment()) return view('not_found');
            $data = ThisModel::getDataForPaymentManage($id);
            $data['documents'] = explode(',', $data['valid_approve_document'] ?? '');

            $templates = [];

            return view($this->view . '.payment_manage', compact(['data', 'templates', 'service_contract']));
        } catch (\Exception $e) {
            dd($e->getMessage());
        }

    }

    // public function deliveryManage(Request $request, $id) {
    //     $contract = Contract::findOrFail($id);
    //     if (!$contract->canManagePayment()) return view('not_found');
    //     $data = Contract::getDataForDeliveryManage($id);
    //     return view($this->view.'.delivery_manage', compact(['data', 'contract']));
    // }

    public function validApproveRequest(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canRequestValidApprove()) {
            $json->success = false;
            $json->message = "Không thể gửi duyệt hiệu lực hợp đồng này!";
            return Response::json($json);
        }

        $rules = [
            'valid_date' => 'required|date',
            'valid_approve_document' => 'required|file|mimes:pdf'
        ];

        $validate = Validator::make(
            $request->all(),
            $rules,
            [
                'valid_date.required' => 'Bắt buộc phải nhập',
                'valid_date.date' => 'Không hợp lệ',
                'valid_approve_document.required' => 'Bắt buộc phải chọn',
                'valid_approve_document.file' => 'Không hợp lệ',
                'valid_approve_document.mimes' => 'Không hợp lệ',
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Gửi duyệt hiệu lực thất bại!";
            return Response::json($json);
        }


        if ($request->valid_approve_document) {
            $s3Client = new CmcS3Helper();
            $valid_approve_document = $s3Client->putFile($request->valid_approve_document, 'contracts');
            $object->valid_approve_document = $valid_approve_document;
        }

        $object->status = 7;
        $object->valid_date = $request->valid_date;
        $object->save();

        $notification = new Notification();
        $notification->url = route("serviceContract.validApprove", $object->id, false);
        $notification->content = "Bạn có một hợp đồng cần duyệt hiệu lực từ " . Auth::user()->fullname;
        $notification->status = 0;
        $notification->receiver_id = $object->valid_approver_id;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $object->valid_approver_id, messageFromNotification($notification));

        $json->success = true;
        $json->message = "Gửi duyệt hiệu lực thành công!";
        return Response::json($json);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function validApproveRequest2(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canRequestValidApprove()) {
            $json->success = false;
            $json->message = "Không thể gửi duyệt hiệu lực hợp đồng này!";
            return Response::json($json);
        }

        $rules = [
            'valid_date' => 'required|date',
            'valid_approve_document' => 'required|file|mimes:pdf'
        ];

        $validate = Validator::make(
            $request->all(),
            $rules,
            [
                'valid_date.required' => 'Bắt buộc phải nhập',
                'valid_date.date' => 'Không hợp lệ',
                'valid_approve_document.required' => 'Bắt buộc phải chọn',
                'valid_approve_document.file' => 'Không hợp lệ',
                'valid_approve_document.mimes' => 'Không hợp lệ',
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Gửi duyệt hiệu lực thất bại!";
            return Response::json($json);
        }


        if ($request->valid_approve_document) {
            $s3Client = new CmcS3Helper();
            $valid_approve_document = $s3Client->putFile($request->valid_approve_document, 'contracts');
            $object->valid_approve_document = $valid_approve_document;
        }

        $object->status = 6;
        $object->valid_date = $request->valid_date;
        $object->save();

//        $notification = new Notification();
//        $notification->url = route("serviceContract.validApprove", $object->id, false);
//        $notification->content = "Bạn có một hợp đồng cần duyệt hiệu lực từ " . Auth::user()->fullname;
//        $notification->status = 0;
//        $notification->receiver_id = $object->valid_approver_id;
//        $notification->created_by = Auth::user()->id;
//
//        $notification->save();

//        Redis::publish("user_notification_" . $object->valid_approver_id, messageFromNotification($notification));

        $json->success = true;
        $json->message = "Thao tác thành công!";
        return Response::json($json);
    }

    public function updateDocuments(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canUpdateValidDocument()) {
            $json->success = false;
            $json->message = "Không thể cập nhật tài liệu hợp đồng này!";
            return Response::json($json);
        }

        $rules = [
            'valid_approve_document' => 'required|array|min:1',
            'valid_approve_document.*' => 'required|file|mimes:pdf'
        ];

        $validate = Validator::make(
            $request->all(),
            $rules,
            [
                'valid_approve_document.*.required' => 'Bắt buộc phải chọn',
                'valid_approve_document.*.file' => 'Không hợp lệ',
                'valid_approve_document.*.mimes' => 'Không hợp lệ',
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Cập nhật thất bại!";
            return Response::json($json);
        }


        if ($request->valid_approve_document) {
            $s3Client = new CmcS3Helper();
            $results = $s3Client->putFiles($request->valid_approve_document, 'contracts');
            $results[] = $object->valid_approve_document;
            $object->valid_approve_document = join(', ', $results);
        }

        $object->save();

        // $notification = new Notification();
        // $notification->url = route("contract.validApprove", $object->id, false);
        // $notification->content = "Bạn có một hợp đồng cần duyệt hiệu lực từ ".Auth::user()->fullname;
        // $notification->status = 0;
        // $notification->receiver_id = $object->valid_approver_id;
        // $notification->created_by = Auth::user()->id;

        // $notification->save();

        // Redis::publish("user_notification_".$object->valid_approver_id, messageFromNotification($notification));

        $json->success = true;
        $json->message = "Cập nhật thành công!";
        $json->data = $object->valid_approve_document;
        return Response::json($json);
    }

    public function validApprove(Request $request, $id)
    {
        $object = ThisModel::query()
            ->with([
                'products',
                'items',
                'costs.cost'
            ])
            ->where('id', $id)
            ->first();
        if (!$object->canValidApproveForm()) return view('not_found');
        $data = SupportAccountingService::getAccountingInfo($object, ServiceContract::class);
        return view($this->view . '.valid_approve', compact('data'));
    }

    public function validApproveAccept(SupportAccountingRequest $request, $id)
    {
        $contract = ThisModel::findOrFail($id);
        if (!$contract->canValidApproveForm() || !$contract->canValidApprove()) {
            return $this->responseErrors("Bạn không đủ quyền");
        }

        DB::beginTransaction();
        try {
            $contract_ = clone $contract;
            SupportAccountingService::calculate($contract_, ServiceContract::class, $request, true);

            $contract->valid_comment = $request->valid_comment;
            $contract->status = 6;
            $contract->save();

            // lưu log duyệt hiệu lực
            ContractApproveHistoryService::saveLogApprove($contract->id, ServiceContract::class, $request->valid_comment, ContractApproveHistory::DUYET_HIEU_LUC);

            $notification = new Notification();
            $notification->url = route("serviceContract.show", $contract->id, false);
            $notification->content = "Hợp đồng số <b>" . $contract->code . "</b> đã có hiệu lực";
            $notification->status = 0;
            $notification->receiver_id = $contract->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $contract->created_by, messageFromNotification($notification));

            DB::commit();
            return $this->responseSuccess($contract, "Duyệt hiệu lực thành công!");
        } catch (Exception $e) {
            DB::rollBack();
            return $this->responseErrors($e->getMessage());
        }
    }

    public function validApproveReject(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canValidApproveForm()) {
            $json->success = false;
            $json->message = "Bạn không đủ quyền!";
            return Response::json($json);
        }
        $rule = [
            'valid_comment' => 'required|max:255'
        ];

        $translate =
            [
                'valid_comment.required' => 'Bắt buộc phải nhập',
                'valid_comment.max' => 'Không được nhập quá 255 ký tự',
            ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Thao tác thất bại!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $object->valid_comment = $request->valid_comment;
            $object->status = 1;
            if (file_exists(public_path() . $object->valid_approve_document)) unlink(public_path() . $object->valid_approve_document);
            $object->valid_approve_document = '';
            $object->save();

            $json->success = true;
            $notification = new Notification();
            $notification->url = route("serviceContract.show", $object->id, false);
            $notification->content = Auth::user()->fullname . " không duyệt hiệu lực hợp đồng số <b>" . $object->code . "</b>";
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $object->created_by, messageFromNotification($notification));

            $json->message = "Thao tác thành công";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function changeValidApprover(SupportAccountingChangeApproverRequest $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$object->canValidApproveForm()) {
            $json->success = false;
            $json->message = "Không có quyền chuyển duyệt hợp đồng này!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $contract_ = clone $object;
            SupportAccountingService::calculate($contract_, ServiceContract::class, $request);

            $object->valid_approver_id = $request->approver_id;
            $object->change_valid_approver_note = $request->note;
            $object->save();

            // lưu log chuyển duyệt hiệu lực
            ContractApproveHistoryService::saveLogApprove($object->id, ServiceContract::class, $request->note, ContractApproveHistory::CHUYEN_DUYET_HIEU_LUC, $request->approver_id);

            $approver_notification = new Notification();
            $approver_notification->url = route("serviceContract.validApprove", $object->id, false);
            $approver_notification->content = "Bạn có một hợp đồng cần duyệt hiệu lực từ " . $object->employee_create->fullname;
            $approver_notification->status = 0;
            $approver_notification->receiver_id = $object->valid_approver_id;
            $approver_notification->created_by = Auth::user()->id;

            $approver_notification->save();

            Redis::publish("user_notification_" . $object->valid_approver_id,
                messageFromNotification($approver_notification));

            $json->success = true;
            $json->message = "Chuyển duyệt thành công!";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            dd($e);
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    // public function printAccounting($id) {
    //     $accounting = ContractAccounting::where('contract_id', $id)->firstOrFail();
    //     $template = $accounting->print_template;
    //     return view('print', compact('template'));
    // }

    // public function exportAccounting($id) {
    //     $accounting = ContractAccounting::where('contract_id', $id)->firstOrFail();
    //     // if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
    //     return (new ContractAccountingExcel)
    //         ->forData($accounting->print_accounting)
    //         ->download('Ho_tro_hach_toan_ke_toan.xlsx');
    // }

    public function getDataForWarehouseExport(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canProductExport()) {
            $json->success = false;
            $json->message = "Không thể xuất hàng cho hợp đồng này";
        }
        $json->success = true;
        $json->data = $object->data_for_warehouse_export;
        return Response::json($json);
    }

    public function getDataForServiceExport(Request $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        if (!$object->canProductExport()) {
            return $this->responseErrors("Không thể yêu cầu làm dịch vụ cho hợp đồng này");
        }
        $data = ThisModel::getDataForServiceExport($id);
        $delivery_cost = $request->get('delivery_cost');
        if ($delivery_cost) {
            if (!$object->canRequestAccountingDelivery()) {
                return $this->responseErrors("Không thể yêu cầu hạch toán chi phí vận chuyển cho hợp đồng này");
            }
            $cost = Cost::query()->where('name', 'Chi phí vận chuyển')->first();
            if (!$cost) {
                $cost = new Cost();
                $cost->name = 'Chi phí vận chuyển';
                $cost->status = 0;
                $cost->kind_of = 1;
                $cost->save();
            }
            $item = ServiceContractCost::query()->where(['parent_id' => $object->id, 'cost_id' => $cost->id])->first();
            if (!$item) {
                $item = new ServiceContractCost();
                $item->parent_id = $object->id;
                $item->cost_id = $cost->id;
                $item->name = $cost->name;
            }
            if ($object->delivery_after_annex_discount) {
                $item->price = $object->delivery_after_annex_discount + $object->delivery_cost_discount - $object->delivery_cost_extra;
            } else {
                $item->price = $object->delivery_cost;
            }
            $item->value_discount = $object->delivery_cost_discount;
            $item->value_extra = $object->delivery_cost_extra;
            $item->total_price = $item->price + $item->value_extra - $item->value_discount;
            $item->coefficient_cost_price = 0;
            $item->save();
            $item->need_export = true;
            $data['costs'] = [$item];
        }
        return $this->responseSuccess($data);
    }

    public function getDataForWarehousePrepick(Request $request, $id)
    {
        $json = new stdClass();
        $object = ThisModel::findOrFail($id);
        if (!$object->canProductPrepick()) {
            $json->success = false;
            $json->message = "Không thể xuất giữ cho hợp đồng này";
        }
        $json->success = true;
        $json->data = $object->data_for_warehouse_prepick;
        return Response::json($json);
    }

    public function getDataForBorrowSell(Request $request, $id)
    {
        $contract = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$contract->canProductExport()) {
            $json->success = false;
            $json->message = "Không thể chọn hợp đồng này";
        }
        $json->success = true;
        $json->data = ThisModel::getDataForBorrowSale($id);
        return Response::json($json);
    }

    // public function getDataForDeliveryManage(Request $request, $id) {
    //     $contract = Contract::findOrFail($id);
    //     $json = new stdClass();
    //     if (!$contract->canManageDelivery()) {
    //         $json->success = false;
    //         $json->message = "Không thể chọn hợp đồng này";
    //     }
    //     $json->success = true;
    //     $json->data = Contract::getDataForDeliveryManage($id);
    //     return Response::json($json);
    // }

    public function validateDiscount($validator) {
        $validator->after(function ($validator) {
            $data = $validator->getData();
            $quotation_products = array_key_exists('products', $data) ? $data['products'] : [];
            if(array_key_exists('items', $data)) {
                $attributes = $data['items'];

                $all_products = [];
                foreach($attributes as $key => $value) {
                    $products = array_key_exists('products', $value) ? $value['products'] : [];
                    $all_products = array_merge($all_products, $products);
                    $serviceQuotationItem1 = ServiceQuotationItem::find($value['quotation_item_id']);
                    $item_price_1 = isset($value['total_discount']) ? $value['total_discount']/$serviceQuotationItem1->qty : 0;
                    foreach($attributes as $key_2 => $value_2) {
                        $serviceQuotationItem2 = ServiceQuotationItem::find($value_2['quotation_item_id']);
                        $item_price_2 = isset($value_2['total_discount']) ? $value_2['total_discount']/$serviceQuotationItem2->qty : 0;
                        if($serviceQuotationItem1->service_id == $serviceQuotationItem2->service_id && $serviceQuotationItem1->service_level_id == $serviceQuotationItem2->service_level_id){
                            if($item_price_1 != $item_price_2) {
                                $validator->errors()->add("items.{$key}.total_discount", 'Không hợp lệ');
                            }
                        }
                    }
                }

                // check gia
                foreach($attributes as $key => $value) {
                    $products = array_key_exists('products', $value) ? $value['products'] : [];
                    foreach($products as $k_product_1 => $product_1) {
                        $serviceQuotationItemProduct1 = ServiceQuotationItemProduct::find($product_1['quotation_item_product_id']);
                        $product_1_price = isset($product_1['total_discount']) ? $product_1['total_discount']/$serviceQuotationItemProduct1->qty : 0;
                        foreach($all_products as $k_product_2 => $product_2) {
                            $serviceQuotationItemProduct2 = ServiceQuotationItemProduct::find($product_2['quotation_item_product_id']);
                            $product_2_price =  isset($product_2['total_discount']) ? $product_2['total_discount']/$serviceQuotationItemProduct2->qty : 0;
                            if($serviceQuotationItemProduct1->product_id == $serviceQuotationItemProduct2->product_id && $serviceQuotationItemProduct1->unit_id == $serviceQuotationItemProduct2->unit_id) {
                                if($product_1_price != $product_2_price) {
                                    $validator->errors()->add("items.{$key}.products.{$k_product_1}.total_discount", 'Không hợp lệ');
                                }
                            }
                        }
                        foreach($quotation_products as $k_product_3 => $quotation_product) {
                            $serviceQuotationItemProduct3 = ServiceQuotationItemProduct::find($quotation_product['quotation_item_product_id']);
                            $product_3_price = isset($quotation_product['total_discount']) ? $quotation_product['total_discount']/$serviceQuotationItemProduct3->qty : 0;
                            if($serviceQuotationItemProduct1->product_id == $serviceQuotationItemProduct3->product_id &&
                                $serviceQuotationItemProduct1->unit_id == $serviceQuotationItemProduct3->unit_id) {
                                    if($product_1_price != $product_3_price) {
                                        $validator->errors()->add("items.{$key}.products.{$k_product_1}.total_discount", 'Không hợp lệ');
                                        $validator->errors()->add("quotation_products.{$k_product_3}.total_discount", 'Không hợp lệ');
                                    }
                                }
                        }
                    }
                }
            }
        });
    }

    public function validateQuotations($quotation_ids)
    {
        $quotations = ServiceQuotation::whereIn('id', $quotation_ids)->get();
        if (!count($quotations)) return true;
        $quotation = $quotations[0];
        if (!$quotation->canCreateContract()) return true;
        for ($i = 1; $i < count($quotations); $i++) {
            if (!$quotations[$i]->canCreateContract()) return false;
            if ($quotation->id == $quotations[$i]->id ||
                $quotation->customer_id != $quotations[$i]->customer_id ||
                $quotation->price_type != $quotations[$i]->price_type ||
                $quotation->vat_percent != $quotations[$i]->vat_percent) {
                return false;
            }
        }
        return true;
    }

    public function printAccounting($id)
    {
        $accounting = SupportAccounting::query()
            ->where([
                'contractable_id' => $id,
                'contractable_type' => ServiceContract::class
            ])
            ->first();

        if (!$accounting) {
            $accounting = ServiceContractAccounting::where('service_contract_id', $id)->firstOrFail();
            $template = $accounting->getPrintTemplate();
        } else {
            $template = (new PrintSupportAccountingService($accounting))->getPrintTemplate();
        }
        return view('print', compact('template'));
    }

    public function printShortAccounting($id)
    {
        $accounting = SupportAccounting::query()
            ->where([
                'contractable_id' => $id,
                'contractable_type' => ServiceContract::class
            ])
            ->first();

        if (!$accounting) {
            $accounting = ServiceContractAccounting::where('service_contract_id', $id)->firstOrFail();
            $template = $accounting->getShortPrintTemplate();
        } else {
            $template = (new PrintSupportAccountingService($accounting, true))->getPrintTemplate();
        }

        return view('print', compact('template'));
    }


    /**
     * @param $id
     * @return JsonResponse
     */
    public function getDataForBillIncomeRequest($id)
    {
        /** @var ServiceContract $contract */
        $contract = ServiceContract::query()->where('id', $id)
            ->with(['customer'])
            ->select('id', 'id as object_id', 'code as object_code', 'customer_id', 'created_by')
            ->with(['employee_create.info'])
            ->first();
        list($status, $message, $data) = $contract->getDataForBillIncomeRequest();
        $contract->dept_after_income_money = $data;
        $contract->object_type = ServiceContract::class;
        $contract->contract_created_by = $contract->employee_create->info->fullname;
        return $this->responseSuccess($contract);
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function getDataForBillPaymentRequest(Request $request, $id)
    {
        /** @var ServiceContract $contract */
        $contract = ServiceContract::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by', 'customer_id')->first();

        $contract->contract_created_by = $contract->employee_create->info->fullname;
        list($status, $message, $data) = $contract->getDataForBillPaymentRequest($request->type, $request->work_id);
        $contract->payment_money = $data;
        if ($status) {
            return $this->responseSuccess($contract);
        } else {
            return $this->responseErrors($message);
        }
    }

    public function getDataForBillAdjustDeptRequest($id)
    {
        $data = ServiceContract::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by')->first();

        $data->contract_created_by = $data->employee_create->info->fullname;

        return $this->responseSuccess($data);
    }

    public function getDataForLiquidationRecord(Request $request, $id)
    {
        $object = ServiceContract::findOrFail($id);
        if (!$object->canCreateLiquidationRecord()) {
            return $this->responseErrors("Không thể tạo biên bản thanh lý cho hợp đồng này");
        }
        $data = ServiceContract::getDataForLiquidationRecord($id);
        return $this->responseSuccess($data);
    }

    /**
     * @param $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     * màn duyệt mới
     */
    public function approve($id)
    {
        $object = ThisModel::query()
            ->with([
                'products',
                'items',
                'costs.cost'
            ])
            ->where('id', $id)
            ->first();
        if (!$object->canView()) return view('not_found');

        $data = ThisModel::getDataForShow($id);

        $data_approve = SupportAccountingService::getAccountingInfo($object, ThisModel::class);

        $object->getLogApproves($object->id, ServiceContract::class);
        $data['log_approves'] = $object->log_approves;

        return view($this->view . '.approve', compact(['data', 'object', 'data_approve']));
    }

    /**
     * @param SupportAccountingChangeApproverRequest $request
     * @param $id
     * @return JsonResponse
     * @throws Exception
     * màn chuyển duyệt trong màn approve
     */
    public function changeValidApprover2(SupportAccountingChangeApproverRequest $request, $id)
    {
        $object = ThisModel::findOrFail($id);
        $json = new stdClass();
//        if (!$object->canValidApproveForm()) {
//            $json->success = false;
//            $json->message = "Không có quyền chuyển duyệt hợp đồng này!";
//            return Response::json($json);
//        }

        DB::beginTransaction();
        try {
            $contract_ = clone $object;
            SupportAccountingService::calculate($contract_, ServiceContract::class, $request);

            $object->approver_id = $request->approver_id;
            $object->valid_approver_id = $request->approver_id;
            $object->change_valid_approver_note = $request->note;
            $object->save();

            // lưu log chuyển duyệt hiệu lực
            ContractApproveHistoryService::saveLogApprove($object->id, ServiceContract::class, $request->note, ContractApproveHistory::CHUYEN_DUYET_HIEU_LUC, $request->approver_id);

            $approver_notification = new Notification();
            $approver_notification->url = route("serviceContract.approve", $object->id, false);
            $approver_notification->content = "Bạn có một hợp đồng cần duyệt từ " . $object->employee_create->fullname;
            $approver_notification->status = 0;
            $approver_notification->receiver_id = $object->valid_approver_id;
            $approver_notification->created_by = Auth::user()->id;

            $approver_notification->save();

            Redis::publish("user_notification_" . $object->valid_approver_id,
                messageFromNotification($approver_notification));

            $json->success = true;
            $json->message = "Chuyển duyệt thành công!";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function printExpectAccounting(Request $request, $id)
    {
        $contract = ServiceContract::findOrFail($id);

        DB::beginTransaction();
        try {
            $supportAccounting = new SupportAccounting();

            $template = $supportAccounting->printExpectAccounting($contract, ServiceContract::class, $request);

            return view('print', compact('template'));
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

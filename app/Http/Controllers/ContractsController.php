<?php

namespace App\Http\Controllers;

use App\Contract;
use App\CustomClasses\Report;
use App\Datatables\Sale\ContractDatatable;
use App\Employee;
use App\ExcelExports\ContractAccountingExcel;
use App\ExcelExports\ContractEligibleMonthlyAccountingExport;
use App\ExcelExports\ContractExtraContent;
use App\ExcelExports\ContractExtraContentProduct;
use App\ExcelExports\ContractExtraContentPromotion;
use App\ExcelExports\ContractList;
use App\ExcelExports\ContractWaitingSettlementExport;
use App\Helpers\CmcS3Helper;
use App\Http\Requests\Sale\SupportAccountingChangeApproverRequest;
use App\Http\Requests\Sale\SupportAccountingRequest;
use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Cost;
use App\Model\Accounting\OpeningContract;
use App\Model\Common\CompanyAccount;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Notification;
use App\Model\Common\PrintTemplate;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WrServiceContract;
use App\Model\Order\BuyContract2;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Product\Brand;
use App\Model\Product\Group;
use App\Model\Product\Manufacture;
use App\Model\Product\Origin;
use App\Model\Product\ProductModel;
use App\Model\Sale\BuyServiceContract;
use App\Model\Sale\ContractAccounting;
use App\Model\Sale\ContractApproveHistory;
use App\Model\Sale\ContractContact;
use App\Model\Sale\ContractCost;
use App\Model\Sale\ContractWaitingMonthlyAccounting;
use App\Model\Sale\ContractWaitingSettlement;
use App\Model\Sale\Customer;
use App\Model\Sale\DebtReminder;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\NormalContract as ThisModel;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\RuleContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SupportAccounting;
use App\Quotation;
use App\Services\Sale\ContractApproveHistoryService;
use App\Services\Contracts\ContractPrintService;
use App\Services\Sale\ContractService;
use App\Services\Sale\Firm\Contract\FirmContractInterestService;
use App\Services\Sale\PrintSupportAccountingService;
use App\Services\Sale\SupportAccountingService;
use App\Services\Sale\UpdateContractWaitingSettlementService;
use Auth;
use Carbon\Carbon;
use DB;
use FastPDF;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use League\Flysystem\Exception;
use PhpOffice\PhpWord\TemplateProcessor;
use Response;
use Spatie\Permission\Models\Role;
use stdClass;
use Validator;
use Yajra\DataTables\DataTables;

class ContractsController extends Controller
{
    use ResponseTrait;
    public function index(Request $request)
    {
        $type = $request->type ?: 'index';
        // $templates = ReportTemplate::printAcceptanceDeliveryTemplates();
        $templates = PrintTemplate::printAcceptanceDeliveryTemplates();
        return view('contracts.index', compact(['type', 'templates']));
    }

    public function install(Request $request)
    {
        $type = $request->type ?: 'install';
        return view('contracts.install', compact(['type']));
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request, ContractDatatable $contractDatatable)
    {
        return $contractDatatable->dataTable($request);
    }

    public function create(Request $request)
    {
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getContractTemplates())->select(['id', 'template', 'name'])->get();
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->with(['currency'])->get();
        $quotations = Quotation::where('created_by', Auth::user()->id)->where('status', 1)->orderBy('created_at', 'desc')->paginate(10);
        $provinces = Province::where('status', 1)->get();
        $brands = Brand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $manufactures = Manufacture::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $origins = Origin::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $groups = Group::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $models = ProductModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();

        $current_user = Auth::user()->info;
        $department_main = $current_user->department;
        $department_main->department_id = $department_main->id;
        $department_main->employees = [
            [
                'employee_id' => Auth::user()->id,
                'employee_code' => $current_user->code,
                'employee_name' => $current_user->fullname,
                'is_current_user' => true,
                'contribution_rate' => 100
            ]
        ];
        $departments_support = [
            ["department_id" => null, "employees" => []],
            ["department_id" => null, "employees" => []],
        ];

        return view('contracts.create', compact(['templates', 'accounts', 'quotations', 'provinces', 'brands',
            'manufactures', 'origins', 'groups', 'models', 'department_main', 'departments_support']));
    }

    public function store(Request $request)
    {
        $count = 1;
        if (ThisModel::whereYear('created_at', date('Y'))->count() > 0) {
            $count = ThisModel::whereYear('created_at', date('Y'))->max('count') + 1;
        }
        $request->request->set('code', generateContractCode($count, $request->code_input));
        $rule = [
            'approver_id' => 'required|exists:employees,id',
            'approver_role_id' => 'required|exists:roles,id',
            'company_account_id' => 'required|exists:company_accounts,id',
            'code' => 'required|max:255|unique:contracts',
            'code_input' => 'required|max:20',
            'quotation_ids' => 'required|array|min:1',
            'quotation_ids.*' => 'required|exists:quotations,id',
            'identity_card_number' => 'required|max:255|regex:/^[\d\-]{9,}$/',
            'identity_card_place' => 'nullable|max:255',
            'identity_card_date' => 'nullable|date',
            'customer_contact_name' => 'nullable|max:255',
            'customer_contact_phone' => 'nullable|max:255',
            'contact_address' => 'nullable|max:255',
            'vat_extra_cost_percent' => 'required|min:0|max:99',
            'commission_cost_percent' => 'required|min:0|max:99',
            'delivery_cost_discount_percent' => 'required|min:0|max:99',
            'contract_promotions.*.unit_id' => 'required|exists:units,id',
            'contract_promotions.*.product_id' => 'required|exists:products,id',
            'contract_promotions.*.quantity' => 'required|numeric|min:0|max:999999999999|not_in:0',

            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|numeric|min:0|max:999999999999|not_in:0',
            'products.*.price' => 'required|numeric|min:0|max:999999999999|not_in:0',
            'products.*.total_amount' => 'required|numeric|min:0|max:999999999999',
            'products.*.extra_cost' => 'nullable|numeric|min:0|max:999999999999',

            'contract_process_payments' => 'required|array|min:1',
            'contract_process_payments.*.deadline' => 'nullable|date|after_or_equal:today',
            'contract_process_payments.*.percent' => 'required|numeric|min:0|max:100',
            'contract_process_payments.*.amount' => 'required|numeric|min:0|max:999999999999',

            'costs' => 'nullable|array|min:0',
            'costs.*.cost_id' => 'required|exists:costs,id',
            'costs.*.price' => 'required|numeric|min:0|max:999999999999',
            'costs.*.value_discount' => 'required|numeric|min:0|max:999999999999',
            'costs.*.value_extra' => 'required|numeric|min:0|max:999999999999',

            'revenue_costs' => 'nullable|array|min:0',
            'revenue_costs.*.cost_id' => 'required|exists:costs,id',
            'revenue_costs.*.price' => 'required|numeric|min:0|max:999999999999',
            'revenue_costs.*.value_discount' => 'required|numeric|min:0|max:999999999999',
            'revenue_costs.*.value_extra' => 'required|numeric|min:0|max:999999999999',

            'state_delivery' => 'nullable|array',
            'state_delivery.*.products' => 'required|array',
            'state_delivery.*.products.*.product_id' => 'required|exists:products,id',
            'state_delivery.*.products.*.quantity' => 'required',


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
            'contract_promotions.*.unit_id.required' => 'Bắt buộc phải chọn',
            'contract_promotions.*.quantity.min' => 'Không hợp lệ',
            'contract_promotions.*.quantity.max' => 'Không hợp lệ',
            'contract_promotions.*.quantity.not_in' => 'Không hợp lệ',
            'contract_promotions.*.quantity.numeric' => 'Không hợp lệ',

            'products.required' => 'Bắt buộc phải chọn',
            'products.array' => 'Không hợp lệ',
            'products.min' => 'Bắt buộc phải chọn',
            'products.*.quantity.min' => 'Không hợp lệ',
            'products.*.quantity.max' => 'Không hợp lệ',
            'products.*.quantity.not_in' => 'Không hợp lệ',
            'products.*.quantity.numeric' => 'Không hợp lệ',
            'products.*.price.min' => 'Không hợp lệ',
            'products.*.price.max' => 'Không hợp lệ',
            'products.*.price.not_in' => 'Không hợp lệ',
            'products.*.price.numeric' => 'Không hợp lệ',
            'products.*.total_amount.min' => 'Không hợp lệ',
            'products.*.total_amount.max' => 'Không hợp lệ',
            'products.*.total_amount.not_in' => 'Không hợp lệ',
            'products.*.total_amount.numeric' => 'Không hợp lệ',
            'products.*.extra_cost.min' => 'Không hợp lệ',
            'products.*.extra_cost.max' => 'Không hợp lệ',
            'products.*.extra_cost.not_in' => 'Không hợp lệ',
            'products.*.extra_cost.numeric' => 'Không hợp lệ',

            'contract_process_payments.required' => 'Không hợp lệ',
            'contract_process_payments.*.deadline.required' => 'Bắt buộc nhập',
            'contract_process_payments.*.deadline.date' => 'Không hợp lệ',
            'contract_process_payments.*.deadline.after_or_equal' => 'Phải lớn hơn hoặc bằng ngày hiện tại',
            'contract_process_payments.*.amount.required' => 'Bắt buộc nhập',
            'contract_process_payments.*.amount.numeric' => 'Không hợp lệ',
            'contract_process_payments.*.amount.min' => 'Không hợp lệ',
            'contract_process_payments.*.amount.max' => 'Không hợp lệ',
            'contract_process_payments.*.percent.required' => 'Bắt buộc nhập',
            'contract_process_payments.*.percent.numeric' => 'Không hợp lệ',
            'contract_process_payments.*.percent.min' => 'Không hợp lệ',
            'contract_process_payments.*.percent.max' => 'Không hợp lệ',
            'template.required' => 'Bắt buộc phải nhập',
            'contract_type.required' => 'Bắt buộc phải nhập',
            'note.max' => 'Nhập tối đa 255 ký tự',
            'customer_deputy_id.required' => 'Bắt buộc phải chọn',


            'state_delivery.array' => 'Phải là mảng',
            'state_delivery.*.products.required' => 'Bắt buộc nhập',
            'state_delivery.*.products.array' => 'Phải là mảng',
            'state_delivery.*.products.*.product_id.required' => 'Bắt buộc phải chọn',
            'state_delivery.*.products.*.product_id.exists' => 'Hàng hóa không tồn tại',
            'state_delivery.*.products.*.quantity.required' => 'Bắt buộc nhập',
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
            $json->message = "Tạo hợp đồng thất bại!";
            return Response::json($json);
        }

        if (!$this->validateQuotations($request->quotation_ids)) {
            $json->success = false;
            $json->message = "Có báo giá không hợp lệ";
            return Response::json($json);
        }

        $quotation = Quotation::findOrFail($request->quotation_ids[0]);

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
            $contract = new Contract();
            $contract->code = $request->code;
            $contract->count = $count;

            $contract->price_type = $quotation->price_type;
            $contract->gara_name = $quotation->gara_name;
            $contract->customer_mobile = $quotation->customer_mobile;
            $contract->customer_short_name = $quotation->customer_short_name;
            $contract->customer_fax = $quotation->customer_fax;

            $contract->customer_id = $request->customer_id;
            $contract->customer_name = $request->customer_name;
            $contract->customer_type = $request->customer_type;
            $contract->identity_card_number = $request->identity_card_number;
            $contract->identity_card_date = $request->identity_card_date;
            $contract->identity_card_place = $request->identity_card_place;
            $contract->deputy_name = $request->deputy_name ? $request->deputy_name : $quotation->customer_name;
            $contract->deputy_role = $request->deputy_role;
            $contract->customer_deputy_id = $request->customer_deputy_id;
            $contract->account_number = $request->account_number;
            $contract->account_name = $request->account_name;
            $contract->bank_name = $request->bank_name;
            $contract->bank_province_id = $request->bank_province_id;
            $contract->bank_branch = $request->bank_branch;
            $contract->customer_contact_name = $request->customer_contact_name;
            $contract->customer_contact_phone = $request->customer_contact_phone;
            $contract->customer_address = $request->customer_address;
            $contract->invoice_export_address = $request->invoice_export_address;
            $contract->contact_address = $request->contact_address;
            $contract->delivery_cost_before_discount = $request->delivery_cost_before_discount;
            $contract->delivery_cost_discount_percent = $request->delivery_cost_discount_percent;
            $contract->delivery_cost_discount = $request->delivery_cost_discount;
            $contract->delivery_cost = $request->delivery_cost;
            $contract->delivery_cost_extra = $request->delivery_cost_extra;
            $contract->delivery_after_annex_discount = $contract->delivery_cost + $contract->delivery_cost_extra - $contract->delivery_cost_discount;
            $contract->sale_invoice = $request->sale_invoice;
            $contract->sale_invoice_percent = $request->sale_invoice_percent;
            $contract->sum_adjusted = 0;
            $contract->total_extra_cost = $request->total_extra_cost;
            $contract->vat_extra_cost_percent = $request->vat_extra_cost_percent;
            $contract->vat_extra_cost = $request->vat_extra_cost;
            $contract->commission_cost_percent = $request->commission_cost_percent;
            $contract->commission_cost = $request->commission_cost;
            $contract->total_cost = $request->total_cost;
            $contract->cost_after_sale = $request->cost_after_sale;
            $contract->cost_after_commission = $request->cost_after_commission;
            $contract->sum_cost_before_discount = $request->sum_cost_before_discount ?: 0;
            $contract->sum_cost_after_discount = $request->sum_cost_after_discount ?: 0;
            $contract->sum_cost = $request->sum_cost ?: 0;
            $contract->cost_before_vat = $request->cost_before_vat;
            $contract->vat_percent = $request->vat_percent;
            $contract->vat_cost = $request->vat_cost;
            $contract->payed_cost = $request->payed_cost;
            $contract->approver_id = $request->approver_id;
            $contract->code_input = $request->code_input;
            $contract->discount = $request->discount;
            $contract->status = $status;
            $contract->approver_role_id = $request->approver_role_id;
            $contract->approver_role = $approver_role->display_name;
            $contract->company_account_id = $request->company_account_id;
            $contract->company_account_number = $company_account->account_number;
            $contract->company_account_name = $company_account->account_name;
            $contract->company_bank_name = $company_account->bank_name;
            $contract->company_bank_branch = $company_account->bank_branch;
            $contract->company_name = $company->name;
            $contract->company_phone = $company->phone;
            $contract->company_address = $company->address;
            $contract->company_tax_code = $company->tax_code;
            $contract->contract_type = $request->contract_type;
            $contract->template = $request->template;
            $contract->note = $request->note;
            $contract->created_by = Auth::user()->id;
            $contract->department_id = Auth::user()->info->department_id;
            $contract->department_name = Auth::user()->info->department->name;
            $contract->valid_approver_id = $request->approver_id;
            $contract->guarantee = $request->guarantee;
            $contract->save();

            $contract->quotations()->sync($this->sortQuotationsToSync($request->quotation_ids));

            if (!$contract->validateComboCampaigns($request->combo_campaigns)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Chương trình khuyến mại không hợp lệ 22";
                return Response::json($json);
            }

            if (!$contract->validateStateDeliveryProduct($request->state_delivery, $request->products)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Tổng số lượng hàng hóa trong các đợt giao hàng vượt quá số lượng hiện có";
                return Response::json($json);
            }

            $contract->syncPromotions($request->contract_promotions);

            $contract->syncProducts($request->products);

            $contract->syncComboCampaigns($request->combo_campaigns);

            $contract->syncPayments($request->contract_process_payments);

            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            $contract->syncCosts($costs);

            $contract->syncStateDelivery($request->state_delivery);
            $rsl = $contract->syncImplement($request);
            if ($rsl == false) {
                return $this->responseErrors("Tổng % hưởng phải đủ 100%", ["departments_support" => []]);
            }

            $message = '';

            if ($status == 2) {
                $notification = new Notification();
//                $notification->url = route("contractShow", $contract->id, false);
                // link đến màn duyệt mới
                $notification->url = route("contract.approve", $contract->id, false);
                $notification->content = "Bạn có một hợp đồng mới cần duyệt từ " . Auth::user()->fullname;
                $notification->status = 0;
                $notification->receiver_id = $contract->approver_id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_" . $contract->approver_id, messageFromNotification($notification));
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
            'quotation_ids.*' => 'required|exists:quotations,id',
            'identity_card_number' => 'required|max:255|regex:/^[\d\-]{9,}$/',
            'identity_card_place' => 'nullable|max:255',
            'identity_card_date' => 'nullable|date',
            'customer_contact_name' => 'nullable|max:255',
            'customer_contact_phone' => 'nullable|max:255',
            'contact_address' => 'nullable|max:255',
            'vat_extra_cost_percent' => 'required|min:0|max:99',
            'commission_cost_percent' => 'required|min:0|max:99',
            'delivery_cost_discount_percent' => 'required|min:0|max:99',

            'contract_promotions.*.unit_id' => 'required|exists:units,id',
            'contract_promotions.*.product_id' => 'required|exists:products,id',
            'contract_promotions.*.quantity' => 'required|numeric|min:0|max:999999999999|not_in:0',

            'costs' => 'nullable|array|min:0',
            'costs.*.cost_id' => 'required|exists:costs,id',
            'costs.*.price' => 'required|numeric|min:0|max:999999999999',
            'costs.*.value_discount' => 'required|numeric|min:0|max:999999999999',
            'costs.*.value_extra' => 'required|numeric|min:0|max:999999999999',

            'revenue_costs' => 'nullable|array|min:0',
            'revenue_costs.*.cost_id' => 'required|exists:costs,id',
            'revenue_costs.*.price' => 'required|numeric|min:0|max:999999999999',
            'revenue_costs.*.value_discount' => 'required|numeric|min:0|max:999999999999',
            'revenue_costs.*.value_extra' => 'required|numeric|min:0|max:999999999999',

            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|numeric|min:0|max:999999999999|not_in:0',
            'products.*.price' => 'required|numeric|min:0|max:999999999999|not_in:0',
            'products.*.total_amount' => 'required|numeric|min:0|max:999999999999',
            'products.*.extra_cost' => 'nullable|numeric|min:0|max:999999999999',

            'state_delivery' => 'nullable|array',
            'state_delivery.*.products' => 'required|array',
            'state_delivery.*.products.*.product_id' => 'required|exists:products,id',
            'state_delivery.*.products.*.quantity' => 'required',

            'contract_process_payments' => 'required|array|min:1',
            'contract_process_payments.*.deadline' => 'nullable|date|after_or_equal:today',
            'contract_process_payments.*.percent' => 'required|numeric|min:0|max:100',
            'contract_process_payments.*.amount' => 'required|numeric|min:0|max:999999999999',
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
            'contract_promotions.*.unit_id.required' => 'Bắt buộc phải chọn',
            'contract_promotions.*.quantity.min' => 'Không hợp lệ',
            'contract_promotions.*.quantity.max' => 'Không hợp lệ',
            'contract_promotions.*.quantity.not_in' => 'Không hợp lệ',
            'contract_promotions.*.quantity.numeric' => 'Không hợp lệ',

            'products.required' => 'Bắt buộc phải chọn',
            'products.array' => 'Không hợp lệ',
            'products.min' => 'Bắt buộc phải chọn',
            'products.*.quantity.min' => 'Không hợp lệ',
            'products.*.quantity.max' => 'Không hợp lệ',
            'products.*.quantity.not_in' => 'Không hợp lệ',
            'products.*.quantity.numeric' => 'Không hợp lệ',
            'products.*.price.min' => 'Không hợp lệ',
            'products.*.price.max' => 'Không hợp lệ',
            'products.*.price.not_in' => 'Không hợp lệ',
            'products.*.price.numeric' => 'Không hợp lệ',
            'products.*.total_amount.min' => 'Không hợp lệ',
            'products.*.total_amount.max' => 'Không hợp lệ',
            'products.*.total_amount.not_in' => 'Không hợp lệ',
            'products.*.total_amount.numeric' => 'Không hợp lệ',
            'products.*.extra_cost.min' => 'Không hợp lệ',
            'products.*.extra_cost.max' => 'Không hợp lệ',
            'products.*.extra_cost.not_in' => 'Không hợp lệ',
            'products.*.extra_cost.numeric' => 'Không hợp lệ',

            'contract_process_payments.required' => 'Không hợp lệ',
            'contract_process_payments.*.deadline.required' => 'Bắt buộc nhập',
            'contract_process_payments.*.deadline.date' => 'Không hợp lệ',
            'contract_process_payments.*.deadline.after_or_equal' => 'Phải lớn hơn hoặc bằng ngày hiện tại',
            'contract_process_payments.*.amount.required' => 'Bắt buộc nhập',
            'contract_process_payments.*.amount.numeric' => 'Không hợp lệ',
            'contract_process_payments.*.amount.min' => 'Không hợp lệ',
            'contract_process_payments.*.amount.max' => 'Không hợp lệ',
            'contract_process_payments.*.percent.required' => 'Bắt buộc nhập',
            'contract_process_payments.*.percent.numeric' => 'Không hợp lệ',
            'contract_process_payments.*.percent.min' => 'Không hợp lệ',
            'contract_process_payments.*.percent.max' => 'Không hợp lệ',
            'template.required' => 'Bắt buộc phải nhập',
            'contract_type.required' => 'Bắt buộc phải nhập',
            'note.max' => 'Nhập tối đa 255 ký tự',
            'customer_deputy_id.required' => 'Bắt buộc phải chọn',


            'state_delivery.array' => 'Phải là mảng',
            'state_delivery.*.products.required' => 'Bắt buộc nhập',
            'state_delivery.*.products.array' => 'Phải là mảng',
            'state_delivery.*.products.*.product_id.required' => 'Bắt buộc phải chọn',
            'state_delivery.*.products.*.product_id.exists' => 'Hàng hóa không tồn tại',
            'state_delivery.*.products.*.quantity.required' => 'Bắt buộc nhập',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();
        $contract = ThisModel::findOrFail($id);
        if ($validate->fails() || !$contract->canEdit()) {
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

        if ($contract->status != 3) {
            $json->success = false;
            $json->message = "Hợp đồng không được sửa";
            return Response::json($json);
        }

        $quotation = Quotation::findOrFail($request->quotation_ids[0]);

        $customer = Customer::findOrFail($quotation->customer_id);
        if ($customer->status == 0) {
            $json->success = false;
            $json->message = "Khách hàng đã bị khóa!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $company = Auth::user()->info->company;
            $now = Carbon::now();
            $status = $request->status == 3 ? 3 : 2;

            $contract->price_type = $quotation->price_type;
            $contract->gara_name = $quotation->gara_name;
            $contract->customer_mobile = $quotation->customer_mobile;
            $contract->customer_short_name = $quotation->customer_short_name;
            $contract->customer_fax = $quotation->customer_fax;

            $contract->customer_id = $request->customer_id;
            $contract->customer_name = $request->customer_name;
            $contract->customer_type = $request->customer_type;
            $contract->identity_card_number = $request->identity_card_number;
            $contract->identity_card_date = $request->identity_card_date;
            $contract->identity_card_place = $request->identity_card_place;
            $contract->deputy_name = $request->deputy_name ? $request->deputy_name : $quotation->customer_name;
            $contract->deputy_role = $request->deputy_role;
            $contract->customer_deputy_id = $request->customer_deputy_id;
            $contract->account_number = $request->account_number;
            $contract->account_name = $request->account_name;
            $contract->bank_name = $request->bank_name;
            $contract->bank_province_id = $request->bank_province_id;
            $contract->bank_branch = $request->bank_branch;
            $contract->customer_contact_name = $request->customer_contact_name;
            $contract->customer_contact_phone = $request->customer_contact_phone;
            $contract->customer_address = $request->customer_address;
            $contract->invoice_export_address = $request->invoice_export_address;
            $contract->contact_address = $request->contact_address;
            $contract->delivery_cost_before_discount = $request->delivery_cost_before_discount;
            $contract->delivery_cost_discount_percent = $request->delivery_cost_discount_percent;
            $contract->delivery_cost_discount = $request->delivery_cost_discount;
            $contract->delivery_cost = $request->delivery_cost;
            $contract->delivery_cost_extra = $request->delivery_cost_extra;
            $contract->delivery_after_annex_discount = $contract->delivery_cost + $contract->delivery_cost_extra - $contract->delivery_cost_discount;
            $contract->sale_invoice = $request->sale_invoice;
            $contract->sale_invoice_percent = $request->sale_invoice_percent;
            $contract->total_extra_cost = $request->total_extra_cost;
            $contract->vat_extra_cost_percent = $request->vat_extra_cost_percent;
            $contract->vat_extra_cost = $request->vat_extra_cost;
            $contract->commission_cost_percent = $request->commission_cost_percent;
            $contract->commission_cost = $request->commission_cost;
            $contract->total_cost = $request->total_cost;
            $contract->cost_after_sale = $request->cost_after_sale;
            $contract->cost_after_commission = $request->cost_after_commission;
            $contract->sum_cost_before_discount = $request->sum_cost_before_discount ?: 0;
            $contract->sum_cost_after_discount = $request->sum_cost_after_discount ?: 0;
            $contract->sum_cost = $request->sum_cost ?: 0;
            $contract->cost_before_vat = $request->cost_before_vat;
            $contract->vat_percent = $request->vat_percent;
            $contract->vat_cost = $request->vat_cost;
            $contract->payed_cost = $request->payed_cost;
            $contract->approver_id = $request->approver_id;
            $contract->discount = $request->discount;
            $contract->status = $status;
            $contract->approver_role_id = $request->approver_role_id;
            $contract->approver_role = $approver_role->display_name;
            $contract->company_account_id = $request->company_account_id;
            $contract->company_account_number = $company_account->account_number;
            $contract->company_account_name = $company_account->account_name;
            $contract->company_bank_name = $company_account->bank_name;
            $contract->company_bank_branch = $company_account->bank_branch;
            $contract->company_name = $company->name;
            $contract->company_phone = $company->phone;
            $contract->company_address = $company->address;
            $contract->company_tax_code = $company->tax_code;
            $contract->contract_type = $request->contract_type;
            $contract->template = $request->template;
            $contract->note = $request->note;
            $contract->created_by = Auth::user()->id;
            $contract->department_id = Auth::user()->info->department_id;
            $contract->department_name = Auth::user()->info->department->name;
            $contract->valid_approver_id = $request->approver_id;
            $contract->guarantee = $request->guarantee;

            $contract->save();

            $contract->quotations()->sync($this->sortQuotationsToSync($request->quotation_ids));


            if (!$contract->validateComboCampaigns($request->combo_campaigns)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Chương trình khuyến mại không hợp lệ 11";
                return Response::json($json);
            }

            if (!$contract->validateStateDeliveryProduct($request->state_delivery, $request->products)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Tổng số lượng hàng hóa trong các đợt giao hàng vượt quá số lượng hiện có";
                return Response::json($json);
            }

            $contract->syncPromotions($request->contract_promotions);

            $contract->syncProducts($request->products);

            $contract->syncComboCampaigns($request->combo_campaigns);

            $contract->syncPayments($request->contract_process_payments);

            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            $contract->syncCosts($costs);

            $contract->syncStateDelivery($request->state_delivery);

            $rsl = $contract->syncImplement($request);
            if ($rsl == false) {
                return $this->responseErrors("Tổng % của tất cả nhân viên trong phòng ban phải đủ 100%", ["departments_support" => []]);
            }

            $message = '';

            if ($status == 2) {
                $notification = new Notification();
//                $notification->url = route("contractShow", $contract->id, false);
                $notification->url = route("contract.approve", $contract->id, false);
                $notification->content = "Bạn có một hợp đồng mới cần duyệt từ " . Auth::user()->fullname;
                $notification->status = 0;
                $notification->receiver_id = $contract->approver_id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_" . $contract->approver_id, messageFromNotification($notification));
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
        $contract = ThisModel::findOrFail($id);
        if (!$contract->canView()) return view('not_found');
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getContractTemplates())->select(['id', 'template', 'name'])->get();
        $data = ThisModel::getDataForShow($id);
        $contract->getLogApproves($contract->id, Contract::class);
        $contract->getImplements($contract->id, Contract::class, 'show');
        $data['department_main'] = $contract->department_main;
        $data['log_approves'] = $contract->log_approves;

        if ($contract->departments_support && $contract->departments_support[0]['department_id']) $data['departments_support'] = $contract->departments_support;

        return view('contracts.show', compact(['data', 'contract', 'templates']));
    }

    public function edit($id)
    {
        $contract = ThisModel::findOrFail($id);
        if (!$contract->canEdit()) return view('not_found');
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getContractTemplates())->select(['id', 'template', 'name'])->get();
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->with(['currency'])->get();
        $provinces = Province::where('status', 1)->get();
        $brands = Brand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $manufactures = Manufacture::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $origins = Origin::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $groups = Group::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $models = ProductModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $data = ThisModel::getDataForEdit($contract->id);
        $quotations = Quotation::where('created_by', Auth::user()->id)->where('status', 1)->orderBy('created_at', 'desc')->paginate(10);

        $contract->getImplements($contract->id);
        $data['department_main'] = $contract->department_main;
        $data['departments_support'] = $contract->departments_support;


        return view('contracts.edit', compact(['templates', 'accounts', 'data', 'contract', 'provinces',
            'brands', 'manufactures', 'origins', 'groups', 'quotations', 'models']));
    }

    // Xóa hợp đồng
    public function delete($id)
    {
        $contract = ThisModel::findOrFail($id);
        if (!$contract->canDelete()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route('contractIndex')->with($message);
        }

        $contract->removeFromDB();

        $message = array(
            "message" => "Xóa hợp đồng thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('contractIndex')->with($message);
    }

    public function accept($id, Request $request)
    {
        $contract = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$contract->canApprove()) {
            return $this->responseErrors("Không có quyền duyệt hợp đồng này!");
        }

        $validate = Validator::make(
            $request->all(),
            [
                'comment' => [
                    Rule::requiredIf($request->status == 3),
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

        // kiểm tra hợp đồng có Doanh số vượt trội và vượt quá hạn mức
        if ($request->status == 1 && ContractService::overMaxExtraPricePercent($contract)) {
            return $this->responseErrors("Hợp đồng vượt quá hạn mức Doanh số vượt trội. Vui lòng chuyển duyệt BGD");
        }

        $now = date('Y-m-d H:i:s');
        $contract->status = $request->status;
        if ($request->status == 1) $contract->approved_date = $now;
        $contract->approve_comment = $request->comment;
        $contract->approver_changed = 1;
        $contract->save();

        // lưu log duyệt hợp đồng
        if($request->status == 1) $typeContractApproveHistory = ContractApproveHistory::DUYET;
        else $typeContractApproveHistory = ContractApproveHistory::KHONG_DUYET;

        ContractApproveHistoryService::saveLogApprove($contract->id, Contract::class, $request->comment, $typeContractApproveHistory);

        // thêm logic lưu thông tin hỗ trợ hạch toán khi duyệt hợp đồng
        if($request->status != 3) {
            $contract_ = clone $contract;
            SupportAccountingService::calculate($contract_, Contract::class, $request, true);

            if (in_array($contract->type, [Contract::HOP_DONG, Contract::DON_HANG])) {
                $payment = $contract->payments[0];
                $debt_reminder = new DebtReminder();
                $debt_reminder->fill([
                    'code' => $debt_reminder->generateCode(),
                    'employee_id' => $contract->created_by,
                    'customer_id' => $contract->customer_id,
                    'contract_id' => $contract->id,
                    'contract_process_payment_id' => $payment->id,
                    'dept_value' => floatval($payment->amount),
                    'status' => 1,
                    'note' => $payment->addition_content,
                    'company_id' => Auth::user()->info->company_id
                ]);
                $debt_reminder->save();
            }
        } else {
            // khi ko duyệt, đổi status support accounting về 2, để trưởng phong đc nhập đề xuất
            $support_accounting = SupportAccounting::query()->where([
                'contractable_id' => $contract->id,
                'contractable_type' => Contract::class,
            ])->first();

            if ($support_accounting) {
                $support_accounting->status = 2;
                $support_accounting->save();
            }
        }
        // end

        $notification = new Notification();

        if ($request->status == 1) {
            $notification->url = route("contractShow", $contract->id, false);
            $notification->content = Auth::user()->fullname . " đã duyệt hợp đồng của bạn.";

            $message = "Duyệt hợp đồng thành công!";
        } else {
            $notification->url = route("contractEdit", $contract->id, false);
            $notification->content = Auth::user()->fullname . " không duyệt hợp đồng của bạn.";
            // update lại người duyệt quay về là trưởng phòng của người lập hợp đồng
            $department_employee_ids = EmployeeManageDepartment::query()
                ->where('department_id', $contract->employee_create->info->department_id)
                ->pluck('employee_id')
                ->toArray();
            if ($department_employee_ids) {
                $contract->approver_id = $contract->valid_approver_id = $department_employee_ids[0];
                $contract->save();
            }

            $message = "Bạn vừa không duyệt đơn hàng/hợp đồng ". $contract->code;
        }

        $notification->status = 0;
        $notification->receiver_id = $contract->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $contract->created_by, messageFromNotification($notification));

        $json->success = true;
        $json->message = $message;
        return Response::json($json);
    }

    // In
    public function print($id, Request $request)
    {
        $contract = Contract::where('id', $id)->firstOrFail();
        if (!$contract->canView()) return view('not_found');
        $template = $contract->print_template;

        if($request->print_type == 'landscape') {
            $view = 'print_landscape';
        } else {
            $view = 'print';
        }

        return view($view, compact('template'));
    }

    public function printGuarantee($id)
    {
        $contract = Contract::where('id', $id)->firstOrFail();
        if (!$contract->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::PHIEU_BAO_HANH)->firstOrFail();
        $template = fillReport($template->template, Contract::printGuarantee($contract, 1));
        $template = clearNull($template);

        $template_ = ReportTemplate::where('id', ReportTemplate::PHIEU_BAO_HANH)->firstOrFail();
        $template_ = fillReport($template_->template, Contract::printGuarantee($contract, 2));
        $template_ = clearNull($template_);

        $template .= '<br><div class="page-break active"></div>' . $template_;
        return view('print', compact('template'));
    }

    // Xem trước khi duyệt
    public function preview($id)
    {
        $contract = ThisModel::where('id', $id)->firstOrFail();
        $json = new stdClass();
        if (!$contract->canView()) {
            $json->success = false;
            return Response::json($json);
        }
        $template = fillReport($contract->template, $contract->print_data);
        $template = clearNull($template);

        $json->success = true;
        $json->data = [
            'template' => $template,
        ];
        return Response::json($json);
    }

    // Xuất docx
    public function exportDocx($id)
    {
        $contract = Contract::where('id', $id)->firstOrFail();
        $template = new TemplateProcessor(storage_path('app/templates/hop_dong_' . $contract->customer_type . '.docx'));

        $name = "HOP_DONG_" . Auth::user()->id . "_" . randomString() . "_" . time() . ".docx";

        Report::fillDocxReport($template, $contract->docx_data);
        $template->cloneRowAndSetValues('index', $contract->docx_products);
        try {
            $template->saveAs(storage_path($name));
        } catch (Exception $e) {
            $message = array(
                "message" => "Đã có lỗi xảy ra!",
                "alert-type" => "danger"
            );
            return redirect()->back()->with($message);
        }
        return response()->download(storage_path($name))->deleteFileAfterSend(true);
    }

    public function changeApprover(Request $request, $id)
    {
        $contract = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$contract->canApprove()) {
            $json->success = false;
            $json->message = "Không có quyền chuyển duyệt hợp đồng này!";
            return Response::json($json);
        }

        $validate = Validator::make(
            $request->all(),
            [
                'approver_id' => 'required|exists:employees,id',
                'role_id' => 'required|exists:roles,id',
                'note' => 'required'
            ],
            [
                'approver_id.required' => 'Bắt buộc phải nhập',
                'role_id.required' => 'Bắt buộc phải nhập',
                'role_id.exists' => 'Không tồn tại',
                'note.required' => 'Bắt buộc phải nhập',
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
//
        $contract->approver_id = $request->approver_id;
        $contract->valid_approver_id = $request->approver_id;
        $contract->approver_role_id = $request->role_id;
        $contract->approver_role = $approver_role->display_name;
        $contract->change_approver_note = $request->note;
        $contract->approver_changed = 1;

        $contract->save();

        // lưu log chuyển duyệt hợp đồng
        ContractApproveHistoryService::saveLogApprove($contract->id, Contract::class, $request->note, ContractApproveHistory::CHUYEN_DUYET, $request->approver_id);

        $notification = new Notification();
        $notification->url = route("contractShow", $contract->id, false);
//        $notification->url = route("contract.approve", $contract->id, false);
        $notification->content = "Hợp đồng số <b>" . $contract->code . "</b> đã được đổi người duyệt";
        $notification->status = 0;
        $notification->receiver_id = $contract->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $contract->created_by, messageFromNotification($notification));

        $approver_notification = new Notification();
        $approver_notification->url = route("contractShow", $contract->id, false);
//        $approver_notification->url = route("contract.approve", $contract->id, false);
        $approver_notification->content = "Bạn có một hợp đồng mới cần duyệt từ " . $contract->employee_create->fullname;
        $approver_notification->status = 0;
        $approver_notification->receiver_id = $contract->approver_id;
        $approver_notification->created_by = $contract->created_by;

        $approver_notification->save();

        Redis::publish("user_notification_" . $contract->approver_id, messageFromNotification($approver_notification));

        $json->success = true;
        $json->message = "Chuyển duyệt hợp đồng thành công!";
        return Response::json($json);
    }

    // Xuất Excel danh sách
    public function exportExcelList()
    {
        $contracts = Contract::select([
            'id',
            'created_at',
            'code',
            'customer_id',
            'payed_cost',
            'created_by',
            'approver_id',
            'approved_date',
            'status'
        ])->with([
            'customer',
            'employee_create',
            'approver' => function ($query) {
                $query->with('info');
            }
        ])->where('status', '!=', 0)->where('created_by', Auth::user()->id)->get();

        return (new ContractList)
            ->forData($contracts)
            ->download('Danh_sach_hop_dong.xlsx');
    }

    // Xuất PDF danh sách
    public function exportPDFList()
    {
        $data = Contract::select([
            'id',
            'created_at',
            'code',
            'customer_id',
            'payed_cost',
            'created_by',
            'approver_id',
            'approved_date',
            'status'
        ])->with([
            'customer',
            'employee_create',
            'approver' => function ($query) {
                $query->with('info');
            }
        ])->where('status', '!=', 0)->where('created_by', Auth::user()->id)->get();
        $pdf = FastPDF::loadView('contracts.exports.list', compact('data'))->setPaper('a4');
        return $pdf->download('Danh_sach_hop_dong.pdf');
    }

    // Xuất docx phụ lục
    public function exportExtraContentDocx($id)
    {
        $contract = Contract::where('id', $id)->firstOrFail();
        $template = new TemplateProcessor(storage_path('app/templates/phu_luc_hop_dong.docx'));

        $name = "PHU_LUC_HOP_DONG_" . Auth::user()->id . "_" . randomString() . "_" . time() . ".docx";

        Report::fillDocxReport($template, $contract->docx_data);
        $template->cloneRowAndSetValues('index', $contract->docx_products);
        foreach ($contract->docx_products as $index => $product) {
            // $template->
        }
        try {
            $template->saveAs(storage_path($name));
        } catch (Exception $e) {
            $message = array(
                "message" => "Đã có lỗi xảy ra!",
                "alert-type" => "danger"
            );
            return redirect()->back()->with($message);
        }
        return response()->download(storage_path($name))->deleteFileAfterSend(true);;
    }

    // Xuất excel phụ lục hàng hóa
    public function exportExtraProductExcel($id)
    {
        $contract = Contract::where('id', $id)->firstOrFail();
        // if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
        return (new ContractExtraContentProduct)
            ->forData($contract->excel_extra_content_product)
            ->download('Phu_luc_hang_hoa.xlsx');
    }

    // Xuất excel phụ lục
    public function exportExtraContentExcel(Request $request, $id)
    {
        $contract = Contract::where('id', $id)->firstOrFail();
        $index = empty($request->index) ? 0 : $request->index;
        // if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
        return (new ContractExtraContent)
            ->forData($contract->getExcelExtraContent($index))
            ->download('Phu_luc_thong_so_ky_thuat.xlsx');
    }

    // Xuất excel phụ lục khuyến mãi
    public function exportExtraPromotionExcel($id)
    {
        $contract = Contract::where('id', $id)->firstOrFail();
        // if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
        return (new ContractExtraContentPromotion)
            ->forData($contract->excel_extra_content_promotion)
            ->download('Phu_luc_hang_khuyen_mai.xlsx');
    }

    public function printExtraContent(Request $request, $id)
    {
        $contract = Contract::where('id', $id)->firstOrFail();
        if (!$contract->canView()) return view('not_found');
        $index = empty($request->index) ? 0 : $request->index;
        $price = empty($request->price) ? 0 : $request->price;
        $template = ReportTemplate::where('id', ReportTemplate::PHU_LUC_TSKT)->firstOrFail();
        $template = fillReport($template->template, $contract->getExtraContent($index, $price));
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function printExtraContentPromotion($id)
    {
        $contract = Contract::where('id', $id)->firstOrFail();
        if (!$contract->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::PHU_LUC_KM)->firstOrFail();
        $template = fillReport($template->template, $contract->extra_content_promotion);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function printExtraContentProduct($id)
    {
        $contract = Contract::where('id', $id)->firstOrFail();
        if (!$contract->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::PHU_LUC_HH)->firstOrFail();
        $template = fillReport($template->template, $contract->extra_content_product);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function printScheduleProduct($id)
    {
        $contract = Contract::where('id', $id)->firstOrFail();
        if (!$contract->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::PHU_LUC_HOP_DONG_DAI_LY)->firstOrFail();
        $template = fillReport($template->template, $contract->schedule_product);
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function requestApprove(Request $request, $id)
    {
        $contract = ThisModel::findOrFail($id);
        $json = new stdClass();
        if (!$contract->canEdit()) {
            $message = array(
                "message" => "Không có quyền gửi duyệt hợp đồng này!",
                "alert-type" => "warning"
            );
            return redirect()->route('contractIndex')->with($message);
        }

        $contract->status = 2;

        $contract->save();

        $notification = new Notification();
        $notification->url = route("contractShow", $contract->id, false);
        $notification->content = "Bạn có một hợp đồng mới cần duyệt từ " . Auth::user()->fullname;
        $notification->status = 0;
        $notification->receiver_id = $contract->approver_id;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $contract->approver_id, messageFromNotification($notification));

        $message = array(
            "message" => "Gửi duyệt thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('contractIndex')->with($message);
    }

    public function paymentManage(Request $request, $id)
    {
        $contract = ThisModel::findOrFail($id);
        if (!$contract->canManagePayment()) return view('not_found');
        $data = ThisModel::getDataForPaymentManage($id);
        $data['documents'] = explode(',', $data['valid_approve_document'] ?? '');
        $templates = [];
        return view('contracts.payment_manage', compact(['data', 'templates', 'contract']));
    }

    public function deliveryManage(Request $request, $id)
    {
        $contract = ThisModel::findOrFail($id);
        if (!$contract->canManagePayment()) return view('not_found');
        $data = ThisModel::getDataForDeliveryManage($id);
        return view('contracts.delivery_manage', compact(['data', 'contract']));
    }

    public function validApproveRequest(Request $request, $id)
    {
        $json = new stdClass();
        $contract = Contract::findOrFail($id);
        if (!$contract->canRequestValidApprove()) {
            $json->success = false;
            $json->message = "Không thể gửi duyệt hiệu lực hợp đồng này!";
            return Response::json($json);
        }

        $rules = [
            'valid_date' => 'required|date',
            'valid_approve_document' => 'required|file|mimes:pdf',
            'expect_install_date' => 'required_if:need_install,true|nullable|date|after:today',
            'ground_design_time_amount' => 'nullable|numeric|min:1',
            'ground_design_date' => 'required_with:ground_design_time_amount|nullable|date|after:today',
            'construction_supervision_time_amount' => 'nullable|numeric|min:1',
            'construction_supervision_date' => 'required_with:construction_supervision_time_amount|nullable|date|after:today',
            'contacts' => [
                ($request->ground_design_time_amount || $request->construction_supervision_time_amount) ? 'required' : 'nullable',
                'array',
                'min:1'
            ],
            'contacts.*.name' => 'required',
            'contacts.*.phone' => 'required|regex:/^(0)[0-9]{9,11}$/',
            'approver_id' => 'nullable|exists:employees,id',
            'approver_role_id' => 'nullable|exists:roles,id',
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

        DB::beginTransaction();
        try {
            $s3Client = new CmcS3Helper();
            $file = $request->file('valid_approve_document');
            $result = $s3Client->putFile($file, 'contracts');
            $valid_approve_document = '';
            if ($result) $valid_approve_document = $result;

            $contract->status = 7;
            $contract->valid_date = $request->valid_date;
            $contract->valid_approve_document = $valid_approve_document;
            $contract->need_install = $request->need_install == 'true';
            $contract->expect_install_date = $request->expect_install_date;

            $contract->ground_design_time_amount = $request->ground_design_time_amount;
            $contract->ground_design_date = $request->ground_design_date;
            $contract->construction_supervision_time_amount = $request->construction_supervision_time_amount;
            $contract->construction_supervision_date = $request->construction_supervision_date;
            $contract->valid_note = $request->valid_note;
            if ($request->approver_id) {
                $approver_role = Role::findOrFail($request->approver_role_id);
                $contract->valid_approver_id = $request->approver_id;
                $contract->approver_role = $approver_role->display_name;
                $contract->approver_role_id = $request->approver_role_id;
            }

            $contract->save();

            $contract->syncContacts($request->contacts);

            $notification = new Notification();
            $notification->url = $contract->type == Contract::HOP_DONG ? route("contract.validApprove", $contract->id, false) : route("liquidationContract.validApprove", $contract->id, false);
            $notification->content = "Bạn có một hợp đồng cần duyệt hiệu lực từ " . Auth::user()->fullname;
            $notification->status = 0;
            $notification->receiver_id = $contract->valid_approver_id;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $contract->valid_approver_id, messageFromNotification($notification));

            DB::commit();
            $json->success = true;
            $json->message = "Gửi duyệt hiệu lực thành công!";
            return Response::json($json);

        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    // form gửi duyệt hiệu lực 2 (ở đây cho nhân viên tự duyệt hiệu luôn)
    public function validApproveRequest2(Request $request, $id)
    {
        $json = new stdClass();
        $contract = Contract::findOrFail($id);
//        if (!$contract->canRequestValidApprove()) {
//            $json->success = false;
//            $json->message = "Không thể gửi duyệt hiệu lực hợp đồng này!";
//            return Response::json($json);
//        }

        $rules = [
            'valid_date' => 'required|date',
            'valid_approve_document' => 'required|file|mimes:pdf',
            'expect_install_date' => 'required_if:need_install,true|nullable|date|after:today',
            'ground_design_time_amount' => 'nullable|numeric|min:1',
            'ground_design_date' => 'required_with:ground_design_time_amount|nullable|date|after:today',
            'construction_supervision_time_amount' => 'nullable|numeric|min:1',
            'construction_supervision_date' => 'required_with:construction_supervision_time_amount|nullable|date|after:today',
            'contacts' => [
                ($request->ground_design_time_amount || $request->construction_supervision_time_amount) ? 'required' : 'nullable',
                'array',
                'min:1'
            ],
            'contacts.*.name' => 'required',
            'contacts.*.phone' => 'required|regex:/^(0)[0-9]{9,11}$/',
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
            $json->message = "Thao tác thất bại";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $s3Client = new CmcS3Helper();
            $file = $request->file('valid_approve_document');
            $result = $s3Client->putFile($file, 'contracts');
            $valid_approve_document = '';
            if ($result) $valid_approve_document = $result;

//            $contract->status = 7;
            $contract->status = Contract::CO_HIEU_LUC;
            $contract->valid_date = $request->valid_date;
            $contract->valid_approve_document = $valid_approve_document;
            $contract->need_install = $request->need_install == 'true';
            $contract->expect_install_date = $request->expect_install_date;

            $contract->ground_design_time_amount = $request->ground_design_time_amount;
            $contract->ground_design_date = $request->ground_design_date;
            $contract->construction_supervision_time_amount = $request->construction_supervision_time_amount;
            $contract->construction_supervision_date = $request->construction_supervision_date;
            $contract->valid_note = $request->valid_note;

            $contract->valid_approver_id = auth()->id();

//            if ($request->approver_id) {
//                $approver_role = Role::findOrFail($request->approver_role_id);
//                $contract->valid_approver_id = $request->approver_id;
//                $contract->approver_role = $approver_role->display_name;
//                $contract->approver_role_id = $request->approver_role_id;
//            }

            $contract->save();

            $contract->syncContacts($request->contacts);

//            $notification = new Notification();
//            $notification->url = $contract->type == Contract::HOP_DONG ? route("contract.validApprove", $contract->id, false) : route("liquidationContract.validApprove", $contract->id, false);
//            $notification->content = "Bạn có một hợp đồng cần duyệt hiệu lực từ " . Auth::user()->fullname;
//            $notification->status = 0;
//            $notification->receiver_id = $contract->valid_approver_id;
//            $notification->created_by = Auth::user()->id;
//
//            $notification->save();

//            Redis::publish("user_notification_" . $contract->valid_approver_id, messageFromNotification($notification));

            DB::commit();
            $json->success = true;
            $json->message = "Thao tác thành công!";
            return Response::json($json);

        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }


    public function updateDocuments(Request $request, $id)
    {
        $json = new stdClass();
        $contract = Contract::findOrFail($id);
        if (!$contract->canUpdateValidDocument()) {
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
            $results[] = $contract->valid_approve_document;
            $contract->valid_approve_document = join(', ', $results);
        }
        $contract->save();

        $json->success = true;
        $json->message = "Cập nhật thành công!";
        $json->data = $contract->valid_approve_document;
        return Response::json($json);
    }

    public function previewSupportAccounting(Request $request, $id)
    {
        $contract = ThisModel::findOrFail($id);
        $data = SupportAccountingService::getAccountingInfo($contract, Contract::class);
        $is_preview = true;

        return view('sale.support_accounting.preview', compact(['contract', 'data', 'is_preview']));
    }

    public function validApprove(Request $request, $id)
    {
        $contract = ThisModel::findOrFail($id);
        if (!$contract->canValidApproveForm()) return view('not_found');
        $data = SupportAccountingService::getAccountingInfo($contract, Contract::class);
        return view('contracts.valid_approve', compact(['contract', 'data']));
    }

    public function validApproveAccept(SupportAccountingRequest $request, $id)
    {
        $json = new stdClass();
        $contract = ThisModel::findOrFail($id);
        if (!$contract->canValidApproveForm() || !$contract->canValidApprove()) {
            $json->success = false;
            $json->message = "Bạn không đủ quyền!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $contract_ = clone $contract;
            SupportAccountingService::calculate($contract_, Contract::class, $request, true);

            $contract->valid_comment = $request->valid_comment;
            $contract->status = 6;
            $contract->save();

            if (in_array($contract->type, [Contract::HOP_DONG, Contract::DON_HANG])) {
                $payment = $contract->payments[0];
                $debt_reminder = new DebtReminder();
                $debt_reminder->fill([
                    'code' => $debt_reminder->generateCode(),
                    'employee_id' => $contract->created_by,
                    'customer_id' => $contract->customer_id,
                    'contract_id' => $contract->id,
                    'contract_process_payment_id' => $payment->id,
                    'dept_value' => floatval($payment->amount),
                    'status' => 1,
                    'note' => $payment->addition_content,
                    'company_id' => Auth::user()->info->company_id
                ]);
                $debt_reminder->save();
            }

            // lưu log duyệt hiệu lực
            ContractApproveHistoryService::saveLogApprove($contract->id, Contract::class, $request->valid_comment, ContractApproveHistory::DUYET_HIEU_LUC);

            $notification = new Notification();
            $notification->url = route("contract.paymentManage", $contract->id, false);
            $notification->content = "Hợp đồng số <b>" . $contract->code . "</b> đã có hiệu lực";
            $notification->status = 0;
            $notification->receiver_id = $contract->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $contract->created_by, messageFromNotification($notification));

            DB::commit();
            $json->success = true;
            $json->message = "Duyệt hiệu lực thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function validApproveReject(Request $request, $id)
    {
        $json = new stdClass();
        $contract = ThisModel::findOrFail($id);
        if (!$contract->canValidApproveForm()) {
            $json->success = false;
            $json->message = "Bạn không đủ quyền!";
            return Response::json($json);
        }
        $rule = [
            'valid_comment' => 'required'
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
            $contract->valid_comment = $request->valid_comment;
            $contract->status = 1;
            if (file_exists(public_path() . $contract->valid_approve_document)) unlink(public_path() . $contract->valid_approve_document);
            $contract->valid_approve_document = '';
            $contract->save();

            $json->success = true;
            $notification = new Notification();
            $notification->url = route("contractShow", $contract->id, false);
            $notification->content = Auth::user()->fullname . " không duyệt hiệu lực hợp đồng số <b>" . $contract->code . "</b>";
            $notification->status = 0;
            $notification->receiver_id = $contract->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $contract->created_by, messageFromNotification($notification));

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
        $contract = Contract::findOrFail($id);
        $json = new stdClass();
        if (!$contract->canValidApproveForm()) {
            $json->success = false;
            $json->message = "Không có quyền chuyển duyệt hợp đồng này!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            // nếu chuyển duyệt lần 1 thì sẽ lưu đề xuất, lần 2 trở đi sẽ chỉ đổi thông tin người duyệt
            if (!$contract->support_accounting) {
                $contract_ = clone $contract;
                SupportAccountingService::calculate($contract_, Contract::class, $request);
            }

            $contract->valid_approver_id = $request->approver_id;
            $contract->change_valid_approver_note = $request->note;
            $contract->approver_changed = 1;

            $contract->save();
            DB::commit();

            // lưu log chuyển duyệt hiệu lực
            ContractApproveHistoryService::saveLogApprove($contract->id, Contract::class, $request->note, ContractApproveHistory::CHUYEN_DUYET_HIEU_LUC, $request->approver_id);

            $approver_notification = new Notification();
            $approver_notification->url = route("contract.validApprove", $contract->id, false);
            $approver_notification->content = "Bạn có một hợp đồng cần duyệt hiệu lực từ " . $contract->employee_create->fullname;
            $approver_notification->status = 0;
            $approver_notification->receiver_id = $contract->valid_approver_id;
            $approver_notification->created_by = Auth::user()->id;

            $approver_notification->save();

            Redis::publish("user_notification_" . $contract->valid_approver_id, messageFromNotification($approver_notification));

            $json->success = true;
            $json->message = "Chuyển duyệt thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    /**
     * @param SupportAccountingChangeApproverRequest $request
     * @param $id
     * @return JsonResponse
     * @throws Exception
     * logic mới: cho nhân viên chuyển duyệt trong màn approver, lưu các thông tin hạch toán đã nhập
     *
     */
    public function changeApprover2(SupportAccountingChangeApproverRequest $request, $id)
    {
        $contract = Contract::findOrFail($id);
        $json = new stdClass();

        DB::beginTransaction();
        try {
            $contract_ = clone $contract;
            SupportAccountingService::calculate($contract_, Contract::class, $request);

            $contract->approver_id = $request->approver_id;

            $contract->change_approver_note = $request->note;

            $contract->approver_changed = 1;

            $contract->save();
            DB::commit();

            // lưu log chuyển duyệt hiệu lực
            ContractApproveHistoryService::saveLogApprove($contract->id, Contract::class, $request->note, ContractApproveHistory::CHUYEN_DUYET, $request->approver_id);

            $approver_notification = new Notification();
            $approver_notification->url = route("contract.approve", $contract->id, false);
            $approver_notification->content = "Bạn có một hợp đồng cần duyệt từ " . $contract->employee_create->fullname;
            $approver_notification->status = 0;
            $approver_notification->receiver_id = $contract->approver_id;
            $approver_notification->created_by = Auth::user()->id;

            $approver_notification->save();

            Redis::publish("user_notification_" . $contract->approver_id, messageFromNotification($approver_notification));

            $json->success = true;
            $json->message = "Chuyển duyệt thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function printAccounting($id)
    {
        $accounting = SupportAccounting::query()
            ->where([
                'contractable_id' => $id,
                'contractable_type' => Contract::class
            ])
            ->first();

        if (!$accounting) {
            $accounting = ContractAccounting::where('contract_id', $id)->firstOrFail();
            $template = $accounting->print_template;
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
                'contractable_type' => Contract::class
            ])
            ->first();
        if (!$accounting) {
            $accounting = ContractAccounting::where('contract_id', $id)->firstOrFail();
            $template = $accounting->short_print_template;
        } else {
            $template = (new PrintSupportAccountingService($accounting, true))->getPrintTemplate();
        }
        return view('print', compact('template'));
    }

    public function exportAccounting($id)
    {
        $accounting = ContractAccounting::where('contract_id', $id)->firstOrFail();
        // if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
        return (new ContractAccountingExcel)
            ->forData($accounting->print_accounting)
            ->download('Ho_tro_hach_toan_ke_toan.xlsx');
    }

    public function getQuotations(Request $request, $id)
    {
        $contract = Contract::where('id', $id)
            ->with([
                'quotations' => function ($q) {
                    $q->select(['quotations.id', 'quotations.code',])
                        ->orderBy('contract_has_quotations.index', 'ASC');
                }
            ])
            ->firstOrFail();
        $json = new stdClass();

        $json->success = true;
        $json->data = $contract->quotations;
        return Response::json($json);
    }

    public function getDataForWarehouseExport(Request $request, $id)
    {
        $contract = Contract::where('id', $id)->where('created_by', Auth::user()->id)->firstOrFail();
        $json = new stdClass();
        $json->success = true;
        if ($request->type == 1) $json->data = $contract->data_for_warehouse_export;
        else if ($request->type == 2) $json->data = $contract->promotion_for_warehouse_export;
        return Response::json($json);
    }

    public function getDataForBorrowSell(Request $request, $id)
    {
        $contract = Contract::findOrFail($id);
        $json = new stdClass();
        if (!$contract->canBorrowSell()) {
            $json->success = false;
            $json->message = "Không thể chọn hợp đồng này";
        } else {
            $json->success = true;
        }
        $data = Contract::getDataForBorrowSale($id, $request->type);
        if ($request->type == 1) {
            $data['support_accounting'] = $contract->support_accounting;
        }
        $json->data = $data;
        return Response::json($json);
    }

    public function getDataForAnnex(Request $request, $id)
    {
        $contract = Contract::findOrFail($id);
        $json = new stdClass();
        if (!$contract->canAnnex()) {
            $json->success = false;
            $json->message = "Không thể chọn hợp đồng này";
        }
        $json->success = true;
        $json->data = Contract::getDataForAnnex($id);
        return Response::json($json);
    }

    public function getDataForAdditionAnnex(Request $request, $id)
    {
        $contract = Contract::findOrFail($id);
        $json = new stdClass();
        if (!$contract->canAdditionAnnex()) {
            $json->success = false;
            $json->message = "Không thể chọn hợp đồng này";
        }
        $json->success = true;
        $json->data = Contract::getDataForAdditionAnnex($id);
        return Response::json($json);
    }

    public function getDataForBillIncomeRequest(Request $request, $id)
    {
        $type = $request->type;
        $is_income_begin = $request->get('is_income_begin');
        if ($type == 'buy_contract_2') {
            $contract = BuyContract2::query()->where('id', $id)
                ->select('id', 'id as object_id', 'code as object_code', 'supplier_id', 'created_by')
                ->with(['employee_create.info', 'supplier'])
                ->first();
        } else if ($type == 'inland_buy_contract') {
            $contract = InlandBuyContract::query()->where('id', $id)
                ->select('id', 'id as object_id', 'code as object_code', 'supplier_id', 'created_by')
                ->with(['employee_create.info', 'supplier'])
                ->first();
        } else if ($type == 'inland_new') {
            $contract = InlandBuyContractNew::query()->where('id', $id)
                ->select('id', 'id as object_id', 'code as object_code', 'supplier_id', 'created_by')
                ->with(['employee_create.info', 'supplier'])
                ->first();
        } else if ($type == 'buy_service_contract') {
            $contract = BuyServiceContract::query()->where('id', $id)
                ->select('id', 'id as object_id', 'code as object_code', 'supplier_id', 'created_by')
                ->with(['employee_create.info', 'supplier'])
                ->first();
        } else if ($type == 'service_contract') { //
            $contract = ServiceContract::query()->where('id', $id)
                ->select('id', 'id as object_id', 'code as object_code', 'customer_id', 'created_by')
                ->with(['employee_create.info', 'customer'])
                ->first();
        } else if ($type == 'project_contract') {
            $contract = ProjectContract::query()->where('id', $id)
                ->select('id', 'id as object_id', 'code as object_code', 'customer_id', 'created_by')
                ->with(['employee_create.info', 'customer'])
                ->first();
        } else if ($type == 'firm_contract') {
            $contract = FirmContract::query()->where('id', $id)
                ->select('id', 'id as object_id', 'code as object_code', 'customer_id', 'created_by')
                ->with(['employee_create.info', 'customer'])
                ->first();
        } else if ($type == 'opening_contract') {
            $contract = OpeningContract::query()->where('id', $id)
                ->select('id', 'id as object_id', 'code as object_code', 'customer_id', 'created_by')
                ->with(['employee_create.info', 'customer'])
                ->first();
        } else if ($type == 'wr_contract') {
            $contract = WrServiceContract::query()->where('id', $id)
                ->select('id', 'id as object_id', 'code as object_code', 'customer_id', 'created_by')
                ->with(['employee_create.info', 'customer'])
                ->first();
        } else {
            $contract = Contract::query()->where('id', $id)
                ->select('id', 'id as object_id', 'code as object_code', 'customer_id', 'customer_name', 'type', 'type as contract_type', 'created_by')
                ->with(['employee_create.info', 'customer'])
                ->first();
        }
        list($status, $message, $data) = AccountDetail::getDebtAfterIncomeMoney($contract->id, get_class($contract), $contract->customer_id ?? null, $contract->supplier_id ?? null, $contract->type == 3, $is_income_begin);
        if (!$status) {
            return $this->responseErrors($message);
        }
        $contract->dept_after_income_money = $data;
        $contract->object_type = get_class($contract);
        $contract->contract_created_by = $contract->employee_create->info->fullname;

        return $this->responseSuccess($contract, $message);

    }

    public function getDataForBillAdjustDeptRequest(Request $request, $id)
    {
        if ($request->type == 'service_contract') {
            $data = ServiceContract::getDataForBillAdjustDeptRequest($id);
        } else if ($request->type == 'project_contract') {
            $data = ProjectContract::getDataForBillAdjustDeptRequest($id);
        } else if ($request->type == 'opening_contract') {
            $data = OpeningContract::getDataForBillAdjustDeptRequest($id);
        } else if ($request->type == 'firm_contract') {
            $data = FirmContract::getDataForBillAdjustDeptRequest($id);
        } else if ($request->type == 'wr_contract') {
            $data = WrServiceContract::getDataForBillAdjustDeptRequest($id);
        } else {
            $data = Contract::getDataForBillAdjustDeptRequest($id);
        }
        if ($data) {
            $data_debt_begin = AccountDetail::getDeclareDebtBegin($data) ?? null;
            if ($data_debt_begin) {
                $debt_begin = floatval($data_debt_begin->dept_1311) - floatval($data_debt_begin->has_1311);
                $has_begin = floatval($data_debt_begin->has_1311) - floatval($data_debt_begin->dept_1311);
            }
            $data->debt_begin = $debt_begin ?? 0;
            $data->has_begin = $has_begin ?? 0;
        }

        return $this->responseSuccess($data);
    }

    /**
     * @param Request $request
     * @param $id
     * @return mixed
     */
    public function getDataForBillPaymentRequest(Request $request, $id)
    {
        $is_payment_begin = $request->get('is_payment_begin');
        /** @var Contract $contract */
        $contract = Contract::query()->where('id', $id)->with(['employee_create'])
            ->select('id', 'code', 'created_by', 'customer_id', 'type')->first();

        $contract->contract_created_by = $contract->employee_create->info->fullname;
        list($status, $message, $data) = $contract->getDataForBillPaymentRequest($request->type, $request->work_id ,$is_payment_begin);

        $contract->payment_money = $data;
        if (!$status) {
            return $this->responseErrors($message);
        }
        return $this->responseSuccess($contract, $message);
    }

    public function printExpectAccounting(Request $request, $id)
    {
        $contract = ThisModel::findOrFail($id);

        DB::beginTransaction();
        try {
            $supportAccounting = new SupportAccounting();

            $template = $supportAccounting->printExpectAccounting($contract, Contract::class, $request);
            return view('print', compact('template'));
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function printAcceptanceDeliveryReport(Request $request, $id)
    {
        $object = ThisModel::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = $object->getAcceptanceDeliveryTemplate($request);

        // if ($request->get('template_id') == ReportTemplate::BIEN_BAN_GIAO_NHAN && $object->promotions()->count()) {
        if ($object->promotions()->count()) {
            $template_ = ReportTemplate::where('id', ReportTemplate::PHU_LUC_KM)->firstOrFail();
            $template_ = fillReport($template_->template, $object->extra_content_promotion);
            $template_ = clearNull($template_);

            $template .= '<br><br><br><div class="page-break active"></div>' . $template_;
        }
        return view('print', compact('template'));
    }

    /**
     * @param $id
     * @param Request $request
     * @return Application|Factory|View
     */
    public function printSpecifications($id, Request $request)
    {
        $contract = Contract::findOrFail($id);
        if (!$contract->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::BAO_GIA_THONG_SO_KY_THUAT)->firstOrFail();
        $template = fillReport($template->template, $contract->getPrintSpecifications());
        $template = clearNull($template);
        return view($request->print_type == 'landscape' ? 'print_landscape' : 'print', compact('template'));
    }

    public function getDataForDeliveryManage(Request $request, $id)
    {
        $contract = Contract::findOrFail($id);
        $json = new stdClass();
        if (!$contract->canManageDelivery()) {
            $json->success = false;
            $json->message = "Không thể chọn hợp đồng này";
        }
        $json->success = true;
        $json->data = Contract::getDataForDeliveryManage($id);
        return Response::json($json);
    }

    public function getExportSummary(Request $request, $id)
    {
        $contract = Contract::findOrFail($id);
        if (!$contract->canView()) return errorResponse("Không thể xem hợp đồng này");
        return successResponse("", $contract->getExportSummary());
    }

    public function getDataForInstallEstimate(Request $request, $id)
    {
        $contract = Contract::findOrFail($id);
        if (!$contract->canInstallEstimate()) return errorResponse("Không thể dự toán hợp đồng này");
        return successResponse("", Contract::getDataForInstallEstimate($id));
    }

    public function sortQuotationsToSync($quotations)
    {
        $result = [];
        foreach ($quotations as $index => $quotation) {
            $result[$quotation] = ['index' => $index];
        }
        return $result;
    }

    public function validateQuotations($quotation_ids)
    {
        $quotations = Quotation::whereIn('id', $quotation_ids)->get();
        if (!count($quotations)) return false;
        $quotation = $quotations[0];
        if ($quotation->status != 1 || $quotation->has_tmp_product) return false;
        for ($i = 1; $i < count($quotations); $i++) {
            if ($quotations[$i]->status != 1 || $quotations[$i]->has_tmp_product) return false;
            if ($quotations[$i]->created_by != Auth::user()->id) return false;
            if ($quotation->id == $quotations[$i]->id ||
                $quotation->customer_id != $quotations[$i]->customer_id ||
                $quotation->price_type != $quotations[$i]->price_type ||
                $quotation->vat_extra_cost_percent != $quotations[$i]->vat_extra_cost_percent ||
                $quotation->commission_cost_percent != $quotations[$i]->commission_cost_percent ||
                $quotation->vat_percent != $quotations[$i]->vat_percent) {
                return false;
            }
        }
        return true;
    }

    public function updatePayments($id, Request $request)
    {
        $rule = [
            'contract_process_payments' => 'required|array|min:1',
            'contract_process_payments.*.deadline' => 'nullable|date|after_or_equal:today',
            'contract_process_payments.*.percent' => 'required|numeric|min:0|max:100',
            'contract_process_payments.*.amount' => 'required|numeric|min:0|max:999999999999',
        ];

        $translate = [
            'contract_process_payments.required' => 'Không hợp lệ',
            'contract_process_payments.*.deadline.required' => 'Bắt buộc nhập',
            'contract_process_payments.*.deadline.date' => 'Không hợp lệ',
            'contract_process_payments.*.deadline.after_or_equal' => 'Phải lớn hơn hoặc bằng ngày hiện tại',
            'contract_process_payments.*.amount.required' => 'Bắt buộc nhập',
            'contract_process_payments.*.amount.numeric' => 'Không hợp lệ',
            'contract_process_payments.*.amount.min' => 'Không hợp lệ',
            'contract_process_payments.*.amount.max' => 'Không hợp lệ',
            'contract_process_payments.*.percent.required' => 'Bắt buộc nhập',
            'contract_process_payments.*.percent.numeric' => 'Không hợp lệ',
            'contract_process_payments.*.percent.min' => 'Không hợp lệ',
            'contract_process_payments.*.percent.max' => 'Không hợp lệ',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $object = Contract::findOrFail($id);
        if ($validate->fails() || !$object->canUpdatePayments()) return errorResponse("", $validate->errors);

        DB::beginTransaction();
        try {
            $version = $object->createVersion();

            $old_payments = $object->payments_for_history;
            $object->syncPayments($request->contract_process_payments);
            $new_payments = $object->payments_for_history;

            if (json_encode($old_payments) != json_encode($new_payments)) {
                $object->createHistoryRecord($version->id, 'payments', $old_payments, $new_payments);
            }
            $object->saveHistory($version->id);

            if (!count($version->histories)) $version->delete();

            DB::commit();
            return successResponse();

        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    /**
     * @param Request $request
     * @param $id
     * @return JsonResponse
     */
    public function getDataForServiceExport(Request $request, $id) {
        $object = Contract::findOrFail($id);
        if (!$object->canProductExport()) {
            return $this->responseErrors("Không thể yêu cầu làm dịch vụ cho hợp đồng này");
        }
        $data = Contract::getDataForServiceExport($id);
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
            $item = ContractCost::query()->where(['parent_id' => $object->id, 'cost_id' => $cost->id])->first();
            if (!$item) {
                $item = new ContractCost();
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
            $item->revenue_calculation = 0;
            $item->save();
            $item->need_export = true;
            $data['costs'] = [$item];
        }
        return $this->responseSuccess($data);
    }

    /**
     * @return Application|Factory|View
     */
    public function listContractWaitingSettlement() {
        return view('contracts.list-contract-waiting-settlement');
    }

    /**
     * @return JsonResponse
     */
    public function updateListContractWaitingSettlement() {
        DB::beginTransaction();
        try {
            ContractWaitingSettlement::query()->where('employee_id', auth()->id())->forceDelete();
            UpdateContractWaitingSettlementService::handleFirmContract();
            UpdateContractWaitingSettlementService::handleWrServiceContract();
            DB::commit();
            return $this->responseSuccess();
        } catch (Exception $e) {
            DB::rollback();
        }

    }

    /**
     * @param Request $request
     * @return JsonResponse
     * @throws \Exception
     */
    public function listContractWaitingSettlementData(Request $request) {
        $objects = ContractWaitingSettlement::searchByFilter($request);
        $user = Auth::user();
        return Datatables::of($objects)
            ->editColumn('contractable_code', function ($object) {
                if ($object->contractable_type === WrServiceContract::class) {
                    $url = route('WarrantyRepairContracts.show', $object->contractable_id);
                    return '<div><a href="' . $url . '" title="Xem hợp đồng" target="_blank">' . $object->contractable->code . '</a></div>';
                } elseif ($object->contractable_type === FirmContract::class) {
                    $url = route('firmContract.show', $object->contractable_id);
                    return '<div><a href="' . $url . '" title="Xem hợp đồng" target="_blank">' . $object->contractable->code . '</a></div>';
                } else {
                    return $object->contractable->link;
                }
            })
            // ->editColumn('product_export_code', function ($object) {
            //     if ($object->product_export_code) {
            //         return '<a target="_blank" href="'.route('productExport.show', $object->product_export_id).'">'.$object->product_export_code.'</a>' . ' (<a target="_blank" href="'.route('productExportRequest.show', $object->product_export_request_id).'">'.$object->product_export_request_code.'</a>)';
            //     } elseif ($object->borrow_sell_code) {
            //         return '<a target="_blank" href="'.route('borrowSell.show', $object->borrow_sell_id).'">'.$object->borrow_sell_code.'</a>' . ' (<a target="_blank" href="'.route('borrowSellRequest.show', $object->borrow_sell_request_id).'">'.$object->borrow_sell_request_code.'</a>)';
            //     } else {
            //         return '-';
            //     }
            // })
            ->editColumn('customer_name', function ($object) {
                return $object->customer_code . " - " . $object->customer_name;
            })
            ->editColumn('valid_date', function ($object) {
                return $object->valid_date ? $object->valid_date->format("d/m/Y") : null;
            })
            ->editColumn('department_id', function ($object) {
                return $object->department->name;
            })
            ->addColumn('action', function ($object) use ($user) {
                if ($user->id == $object->employee_id) {
                    if ($object->contractable_type == FirmContract::class) {
                        $params = ['firm_contract_id' => $object->contractable_id];
                    } else {
                        $params = ['wr_service_contract_id' => $object->contractable_id];
                    }
                    return '<a href="' . route('settlementContract.create', $params) . '" class="btn btn-primary">Quyết toán hợp đồng</a>';
                }
                return '';
            })
            ->rawColumns(['action', 'contractable_code', 'product_export_code'])
            ->addIndexColumn()
            ->make(true);
    }

    /**
     * @return Application|Factory|View
     */
    public function listContractEligibleMonthlyAccounting() {
        return view('contracts.list-contract-eligible-monthly-accounting');
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Exception
     */
    public function listContractEligibleMonthlyAccountingData(Request $request) {
        $objects = ContractWaitingMonthlyAccounting::searchByFilter($request);

        return Datatables::of($objects)
            ->editColumn('contractable_code', function ($object) {
                if ($object->contractable_type === ServiceContract::class) {
                    $url = route('serviceContract.show', $object->contractable_id);
                    return '<div><a href="' . $url . '" title="Xem hợp đồng" target="_blank">' . $object->contractable->code . '</a></div>';
                } else {
                    return $object->contractable->link;
                }
            })
            ->editColumn('product_export_code', function ($object) {
                if ($object->product_export_code) {
                    return '<a target="_blank" href="'.route('productExport.show', $object->product_export_id).'">'.$object->product_export_code.'</a>' . ' (<a target="_blank" href="'.route('productExportRequest.show', $object->product_export_request_id).'">'.$object->product_export_request_code.'</a>)';
                } elseif ($object->borrow_sell_code) {
                    return '<a target="_blank" href="'.route('borrowSell.show', $object->borrow_sell_id).'">'.$object->borrow_sell_code.'</a>' . ' (<a target="_blank" href="'.route('borrowSellRequest.show', $object->borrow_sell_request_id).'">'.$object->borrow_sell_request_code.'</a>)';
                } else {
                    return '-';
                }
            })
            ->editColumn('customer_name', function ($object) {
                return $object->customer_code . " - " . $object->customer_name;
            })
            ->editColumn('valid_date', function ($object) {
                return $object->valid_date ? $object->valid_date->format("d/m/Y") : '';
            })
            ->editColumn('amount_commission_condition', function ($object) {
                return number_format($object->amount_commission_condition);
            })
            ->editColumn('amount_paid', function ($object) {
                return number_format($object->amount_paid);
            })
            ->editColumn('monthly_commission_balance', function ($object) {
                return number_format($object->sum_has_3524 - $object->sum_debt_3524);
            })
            ->editColumn('department_id', function ($object) {
                return $object->department->name;
            })
            ->rawColumns(['contractable_code', 'product_export_code'])
            ->addIndexColumn()
            ->make(true);
    }


    /** xuất danh sách quyết toán hợp đồng
     * @param Request $request
     * @return \Illuminate\Http\Response|\Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportListContractWaitingSettlement(Request $request) {
        $data = ContractWaitingSettlement::searchByFilter($request)->get();

        $result['HEADER'] = Auth::user()->info->company->header;
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');
        $result['CHI_TIET'] = (new ContractPrintService())->getTableListContractWaitingSettlement($data);

        return (new ContractWaitingSettlementExport())
            ->forData($result, $request->all())
            ->download('danh_sach_cho_quyet_toan_hop_dong.xlsx');
    }

    /** in danh sách quyết toán hợp đồng
     * @param Request $request
     * @return Application|Factory|View
     */
    public function printListContractWaitingSettlement(Request $request) {
        $employee_create = auth()->user();
        $data = ContractWaitingSettlement::searchByFilter($request)->get();

        $result['HEADER'] = Auth::user()->info->company->header;
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');
        $result['CHI_TIET'] = (new ContractPrintService())->getTableListContractWaitingSettlement($data);

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::DANH_SACH_CHO_QUYET_TOAN_HOP_DONG);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }

    /** xuất danh sách đủ điều kiện hạch toán hoa hồng tháng
     * @param Request $request
     * @return \Illuminate\Http\Response|\Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function exportListContractEligibleMonthlyAccounting(Request $request) {
        $data = ContractWaitingMonthlyAccounting::searchByFilter($request)->get();

        $result['CHI_TIET'] = (new ContractPrintService())->getTableListContractEligibleMonthlyAccounting($data);

        return (new ContractEligibleMonthlyAccountingExport())
            ->forData($result, $request->all())
            ->download('danh_sach_du_dieu_kien_hach_toan_hoa_hong_thang.xlsx');
    }

    /** in danh sách đủ điều kiện hạch toán hoa hồng tháng
     * @param Request $request
     * @return Application|Factory|View
     */
    public function printListContractEligibleMonthlyAccounting(Request $request) {
        $data = ContractWaitingMonthlyAccounting::searchByFilter($request)->get();

        $filters = $request->all();
        $company = @$filters['company'] ? \App\Model\Common\Company::find($filters['company']) : null;
        $department = @$filters['department'] ? \App\Model\Common\Department::find($request->all()['department']) : null;
        $contract_code = @$filters['contractable_code'] ?? null;
        $product_export_code = @$filters['product_export_code'] ?? null ;
        $product_export_request_code = @$filters['product_export_request_code'] ?? null;
        $customer = @$filters['customer'] ? \App\Model\Sale\Customer::find($request->all()['customer']) : null;

        $result['CONG_TY'] = $company->name ?? '';
        $result['PHONG_BAN'] = $department->name ?? '';
        $result['HOP_DONG'] = $contract_code;
        $result['PHIEU_XUAT_HANG'] = $product_export_code;
        $result['PHIEU_YC_XUAT_HANG'] = $product_export_request_code;
        $result['KHACH_HANG'] = $customer ? ($customer->code .'-'. str_replace('&', ' &amp; ', $customer->fullname)) : '';
        $result['CHI_TIET'] = (new ContractPrintService())->getTableListContractEligibleMonthlyAccounting($data);

        $template = ReportTemplate::query()->findOrFail(ReportTemplate::DANH_SACH_DU_DIEU_KIEN_HACH_TOAN_HOA_HONG_THANG);
        $template = fillReport($template->template, $result);
        $template = clearNull($template);

        return view('print_landscape', compact('template'));
    }


    /**
     * @param $id
     * @return Application|Factory|View
     * màn duyệt hợp đồng
     */
    public function approve($id)
    {
        $contract = ThisModel::findOrFail($id);
        if (!$contract->canView()) return view('not_found');
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getContractTemplates())->select(['id', 'template', 'name'])->get();
        $data = ThisModel::getDataForShow($id);
        $contract->getLogApproves($contract->id, Contract::class);
        $contract->getImplements($contract->id, Contract::class, 'show');
        $data['department_main'] = $contract->department_main;
        $data['log_approves'] = $contract->log_approves;

        if ($contract->departments_support && $contract->departments_support[0]['department_id']) $data['departments_support'] = $contract->departments_support;

        if ($contract->type == Contract::HOP_DONG_NGUYEN_TAC) {
            $contract_type = RuleContract::class;
        } else {
            $contract_type = Contract::class;
        }

        $support_accounting = SupportAccountingService::getAccountingInfo($contract, $contract_type);

        $no_comment = true;
        return view('contracts.approve', compact(['data', 'contract', 'templates', 'support_accounting', 'contract_type', 'no_comment']));
    }

    public function submitApprove(Request $request, $id) {
        $json = new stdClass();

        $contract = ThisModel::findOrFail($id);

        DB::beginTransaction();
        try {
            $contract_ = clone $contract;
            SupportAccountingService::calculate($contract_, Contract::class, $request, true);

            $contract->valid_comment = $request->valid_comment;
            $contract->status = 6;
            $contract->save();

            if (in_array($contract->type, [Contract::HOP_DONG, Contract::DON_HANG])) {
                $payment = $contract->payments[0];
                $debt_reminder = new DebtReminder();
                $debt_reminder->fill([
                    'code' => $debt_reminder->generateCode(),
                    'employee_id' => $contract->created_by,
                    'customer_id' => $contract->customer_id,
                    'contract_id' => $contract->id,
                    'contract_process_payment_id' => $payment->id,
                    'dept_value' => floatval($payment->amount),
                    'status' => 1,
                    'note' => $payment->addition_content,
                    'company_id' => Auth::user()->info->company_id
                ]);
                $debt_reminder->save();
            }


            DB::commit();
            $json->success = true;
            $json->message = "Duyệt hiệu lực thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function getContractsUnfinished(Request $request)
    {
        if($request->contract_type == 'firm_contract') {
            $contractsUnfinished = FirmContract::query()->contractUnfinished($request);
        }

        return Datatables::of($contractsUnfinished)
            ->editColumn('code', function ($contract) use ($request)  {
                if($request->contract_type == 'firm_contract'){
                    $link = route('firmContract.show', $contract->id);
                }

                return '<a href="'.$link.'" title="Xem" target="_blank">' . $contract->code . '</a>';
            })
            ->editColumn('total_after_vat', function ($contract) {
                    return formatCurrency($contract->total_after_vat);
            })
            ->editColumn('employee_create', function ($contract) {
                    return $contract->employee_create->fullname;
            })
            ->editColumn('department', function ($contract) {
                    return $contract->employee_create->info->department->name;
            })
            ->rawColumns(['code'])
            ->addIndexColumn()
            ->make(true);
    }

}

<?php

namespace App\Http\Controllers\Sale;

use App\Contract;
use App\Employee;
use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\SupportAccountingChangeApproverRequest;
use App\Model\Common\CompanyAccount;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Notification;
use App\Model\Common\PrintTemplate;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Product\Brand;
use App\Model\Product\Group;
use App\Model\Product\Manufacture;
use App\Model\Product\Origin;
use App\Model\Product\ProductModel;
use App\Model\Sale\ContractApproveHistory;
use App\Model\Sale\ContractProcessPayment;
use App\Model\Sale\Customer;
use App\Model\Sale\LiquidationContract;
use App\Model\Sale\SaleOrder;
use App\Model\Sale\SupportAccounting;
use App\Quotation;
use App\Services\Sale\ContractApproveHistoryService;
use App\Services\Sale\SupportAccountingService;
use Auth;
use Carbon\Carbon;
use DB;
use FastPDF;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\View\Factory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use League\Flysystem\Exception;
use Response;
use Spatie\Permission\Models\Role;
use stdClass;
use Validator;

class SaleOrdersController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->type ?: 'index';
        // $templates = ReportTemplate::printAcceptanceDeliveryTemplates();
        $templates = PrintTemplate::printAcceptanceDeliveryTemplates();
        return view('sale.sale_orders.index', compact(['type', 'templates']));
    }

    public function create()
    {
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->with(['currency'])->get();
        $quotations = Quotation::where('created_by', Auth::user()->id)->where('status', 1)->orderBy('created_at', 'desc')->paginate(10);
        $provinces = Province::where('status', 1)->get();
        $brands = Brand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $manufactures = Manufacture::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $origins = Origin::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $groups = Group::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $models = ProductModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getSaleOrderTemplates())->select(['id', 'template', 'name'])->get();
        return view('sale.sale_orders.create', compact(['accounts', 'quotations', 'provinces', 'brands', 'manufactures', 'origins', 'groups', 'models', 'templates']));
    }

    public function store(Request $request)
    {
        $rule = [
            'approver_id' => 'required|exists:employees,id',
            'approver_role_id' => 'required|exists:roles,id',
            'company_account_id' => 'required|exists:company_accounts,id',
            'quotation_id' => 'required|exists:quotations,id',
            'identity_card_number' => 'required|max:255|regex:/^[\d\-]{9,}$/',
            'identity_card_place' => 'nullable|max:255',
            'identity_card_date' => 'nullable|date',
            'customer_contact_name' => 'nullable|max:255',
            'customer_contact_phone' => 'nullable|max:255',
            'contact_address' => 'nullable|max:255',
            'promotions.*.unit_id' => 'required|exists:units,id',
            'promotions.*.product_id' => 'required|exists:products,id',
            'promotions.*.quantity' => 'required|numeric|min:0|max:999999999999|not_in:0',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|numeric|min:0|max:999999999999|not_in:0',
            'products.*.price' => 'required|numeric|min:0|max:999999999999|not_in:0',
            'products.*.total_amount' => 'required|numeric|min:0|max:999999999999',
            'products.*.extra_cost' => 'nullable|numeric|min:0|max:999999999999',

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

            'customer_deputy_id' => [
                Rule::requiredIf($request->customer_type == 2),
            ],
            'deputy_name' => [
                Rule::requiredIf($request->customer_type == 2),
            ],
            'deputy_role' => [
                Rule::requiredIf($request->customer_type == 2),
            ],
            'note' => 'nullable|max:255',
            'template' => 'required'
        ];

        $translate = [
            'approver_id.required' => 'Bắt buộc phải nhập',
            'approver_role_id.required' => 'Bắt buộc phải chọn',
            'approver_role_id.exists' => 'Không tồn tại',
            'company_account_id.required' => 'Bắt buộc phải chọn',
            'company_account_id.exists' => 'Không tồn tại',
            'code.required' => 'Bắt buộc phải nhập',
            'code.unique' => 'Mã đã tồn tại trên hệ thống',
            'identity_card_number.required' => 'Bắt buộc phải nhập',
            'identity_card_number.max' => 'Không hợp lệ',
            'identity_card_number.regex' => 'Không hợp lệ',
            'identity_card_date.date' => 'Không hợp lệ',
            'identity_card_place.max' => 'Không hợp lệ',
            'deputy_name.required' => 'Bắt buộc phải nhập',
            'deputy_role.required' => 'Bắt buộc phải nhập',
            'quotation_id.required' => 'Bắt buộc phải nhập',
            'quotation_id.exists' => 'Không tồn tại',
            'customer_contact_name.max' => 'Không hợp lệ',
            'customer_contact_phone.max' => 'Không hợp lệ',
            'contact_address.max' => 'Không hợp lệ',
            'products.*.quantity.min' => 'Không hợp lệ',
            'products.*.quantity.max' => 'Không hợp lệ',
            'products.*.quantity.not_in' => 'Không hợp lệ',
            'products.*.quantity.numeric' => 'Không hợp lệ',
            'promotions.*.unit_id.required' => 'Bắt buộc phải chọn',
            'promotions.*.quantity.min' => 'Không hợp lệ',
            'promotions.*.quantity.max' => 'Không hợp lệ',
            'promotions.*.quantity.not_in' => 'Không hợp lệ',
            'promotions.*.quantity.numeric' => 'Không hợp lệ',
            'customer_deputy_id.required' => 'Bắt buộc phải chọn',
            'note.max' => 'Nhập tối đa 255 ký tự',
            'template.required' => 'Bắt buộc phải nhập',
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
            $json->message = "Tạo đơn hàng thất bại!";
            return Response::json($json);
        }

        $quotation = Quotation::findOrFail($request->quotation_id);

        if (!$quotation->canCreateSaleOrder()) {
            $json->success = false;
            $json->message = "Báo giá không thể bán lẻ!";
            return Response::json($json);
        }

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
            $object = new SaleOrder();
            $object->count = 0;
            $object->code = randomString(20);

            $object->price_type = 1;
            $object->gara_name = $quotation->gara_name;
            $object->customer_mobile = $quotation->customer_mobile;
            $object->customer_short_name = $quotation->customer_short_name;
            $object->customer_fax = $quotation->customer_fax;

            $object->type = SaleOrder::DON_HANG;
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

            $object->delivery_cost_before_discount = $request->delivery_cost + $request->delivery_cost_discount;
            $object->delivery_cost_discount_percent = $request->delivery_cost_discount_percent;
            $object->delivery_cost_discount = $request->delivery_cost_discount;
            $object->delivery_cost = $request->delivery_cost;

            $object->delivery_cost_extra = 0;
            $object->sale_invoice = $request->sale_invoice ?: 0;
            $object->sale_invoice_percent = $request->sale_invoice_percent ?: 0;
            $object->total_extra_cost = 0;
            $object->vat_extra_cost_percent = 0;
            $object->vat_extra_cost = 0;
            $object->sum_adjusted = 0;
            $object->commission_cost_percent = $request->commission_cost_percent ?: 0;
            $object->commission_cost = $request->commission_cost ?: 0;
            $object->total_cost = $request->total_cost;
            $object->cost_after_sale = $request->cost_after_sale;
            $object->cost_after_commission = $request->cost_after_commission;
            $object->sum_cost_before_discount = $request->sum_cost_before_discount;
            $object->sum_cost_after_discount = $request->sum_cost_after_discount;
            $object->sum_cost = $request->sum_cost;
            $object->cost_before_vat = $request->cost_before_vat;
            $object->vat_percent = $request->vat_percent;
            $object->vat_cost = $request->vat_cost;
            $object->payed_cost = $request->payed_cost;
            $object->approver_id = $request->approver_id;
            $object->code_input = '';
            $object->discount = $request->discount;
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
            $object->contract_type = 0;
            $object->note = $request->note;
            $object->created_by = Auth::user()->id;
            $object->department_id = Auth::user()->info->department_id;
            $object->department_name = Auth::user()->info->department->name;
            $object->valid_approver_id = $request->approver_id;
            $object->template = $request->template;
            $object->guarantee = $request->guarantee;
            $object->save();

            $object->generateCode();

            $object->quotations()->sync([$request->quotation_id => ['index' => 0]]);

            // if (!$object->validatePromotions($request->promotions)) {
            //     DB::rollBack();
            //     $json->success = false;
            //     $json->message = "Sản phẩm khuyến mại không hợp lệ";
            //     return Response::json($json);
            // }

            if (!$object->validateComboCampaigns($request->combo_campaigns)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Chương trình khuyến mại không hợp lệ";
                return Response::json($json);
            }

            $object->syncPromotions($request->promotions);

            $object->syncProducts($request->products);

            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            $object->syncCosts($costs);

            $object->syncComboCampaigns($request->combo_campaigns);

            ContractProcessPayment::create([
                'index' => 1,
                'deadline' => null,
                'amount' => $object->payed_cost,
                'percent' => 100,
                'note' => '',
                'addition_content' => '',
                'contract_id' => $object->id,
                'created_by' => Auth::user()->id
            ]);

            $message = '';

            if ($status == 2) {
                $notification = new Notification();
//                $notification->url = route("saleOrder.show", $object->id, false);
                $notification->url = route("saleOrder.approve", $object->id, false);
                $notification->content = "Bạn có một đơn hàng mới cần duyệt từ " . Auth::user()->fullname;
                $notification->status = 0;
                $notification->receiver_id = $object->approver_id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_" . $object->approver_id, messageFromNotification($notification));
                $message = "Đơn hàng tạo thành công! Đơn hàng cần được duyệt trước khi có hiệu lực, vui lòng theo dõi thông báo";
            }

            if ($status == 3) {
                $message = "Đơn hàng lưu thành công! Đơn hàng cần được gửi duyệt trước khi có hiệu lực";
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
            'identity_card_number' => 'required|max:255|regex:/^[\d\-]{9,}$/',
            'identity_card_place' => 'nullable|max:255',
            'identity_card_date' => 'nullable|date',
            'customer_contact_name' => 'nullable|max:255',
            'customer_contact_phone' => 'nullable|max:255',
            'contact_address' => 'nullable|max:255',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|numeric|min:0|max:999999999999|not_in:0',
            'products.*.price' => 'required|numeric|min:0|max:999999999999|not_in:0',
            'products.*.total_amount' => 'required|numeric|min:0|max:999999999999',
            'products.*.extra_cost' => 'nullable|numeric|min:0|max:999999999999',
            'promotions.*.unit_id' => 'required|exists:units,id',
            'promotions.*.product_id' => 'required|exists:products,id',
            'promotions.*.quantity' => 'required|numeric|min:0|max:999999999999|not_in:0',

            'costs' => 'nullable|array|min:0',
            'costs.*.cost_id' => 'required|exists:costs,id',
            'costs.*.price' => 'required|numeric|min:0|max:999999999999',
            'costs.*.value_discount' => 'required|numeric|min:0|max:999999999999',
            'costs.*.value_extra' => 'nullable|numeric|min:0|max:999999999999',

            'revenue_costs' => 'nullable|array|min:0',
            'revenue_costs.*.cost_id' => 'required|exists:costs,id',
            'revenue_costs.*.price' => 'required|numeric|min:0|max:999999999999',
            'revenue_costs.*.value_discount' => 'required|numeric|min:0|max:999999999999',
            'revenue_costs.*.value_extra' => 'nullable|numeric|min:0|max:999999999999',

            'customer_deputy_id' => [
                Rule::requiredIf($request->customer_type == 2),
            ],
            'deputy_name' => [
                Rule::requiredIf($request->customer_type == 2),
            ],
            'deputy_role' => [
                Rule::requiredIf($request->customer_type == 2),
            ],
            'note' => 'nullable|max:255',
            'template' => 'required'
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
            'customer_contact_name.max' => 'Không hợp lệ',
            'customer_contact_phone.max' => 'Không hợp lệ',
            'contact_address.max' => 'Không hợp lệ',
            'products.*.quantity.min' => 'Không hợp lệ',
            'products.*.quantity.max' => 'Không hợp lệ',
            'products.*.quantity.not_in' => 'Không hợp lệ',
            'products.*.quantity.numeric' => 'Không hợp lệ',
            'promotions.*.unit_id.required' => 'Bắt buộc phải chọn',
            'promotions.*.quantity.min' => 'Không hợp lệ',
            'promotions.*.quantity.max' => 'Không hợp lệ',
            'promotions.*.quantity.not_in' => 'Không hợp lệ',
            'promotions.*.quantity.numeric' => 'Không hợp lệ',
            'note.max' => 'Nhập tối đa 255 ký tự',
            'customer_deputy_id.required' => 'Bắt buộc phải chọn',
            'template.required' => 'Bắt buộc phải nhập',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();
        $object = SaleOrder::findOrFail($id);
        if ($validate->fails() || !$object->canEdit()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa đơn hàng thất bại!";
            return Response::json($json);
        }
        $approver_role = Role::findOrFail($request->approver_role_id);
        $company_account = CompanyAccount::findOrFail($request->company_account_id);

        $customer = Customer::findOrFail($object->customer_id);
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
            $object->sale_invoice = $request->sale_invoice ?: 0;
            $object->sale_invoice_percent = $request->sale_invoice_percent ?: 0;
            $object->commission_cost_percent = $request->commission_cost_percent;
            $object->commission_cost = $request->commission_cost;
            $object->total_cost = $request->total_cost;
            $object->cost_after_sale = $request->cost_after_sale;
            $object->cost_after_commission = $request->cost_after_commission;
            $object->sum_cost_before_discount = $request->sum_cost_before_discount;
            $object->sum_cost_after_discount = $request->sum_cost_after_discount;
            $object->sum_cost = $request->sum_cost;
            $object->cost_before_vat = $request->cost_before_vat;
            $object->vat_percent = $request->vat_percent;
            $object->vat_cost = $request->vat_cost;
            $object->payed_cost = $request->payed_cost;
            $object->approver_id = $request->approver_id;
            $object->discount = $request->discount;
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
            $object->note = $request->note;
            $object->department_id = Auth::user()->info->department_id;
            $object->department_name = Auth::user()->info->department->name;
            $object->valid_approver_id = $request->approver_id;
            $object->template = $request->template;

            $object->delivery_cost_before_discount = $request->delivery_cost;
            $object->delivery_cost_discount_percent = $request->delivery_cost_discount_percent;
            $object->delivery_cost_discount = $request->delivery_cost_discount;
            $object->delivery_cost = $request->delivery_cost;
            $object->guarantee = $request->guarantee;

            $object->save();

            // if (!$object->validatePromotions($request->promotions)) {
            //     DB::rollBack();
            //     $json->success = false;
            //     $json->message = "Sản phẩm khuyến mại không hợp lệ";
            //     return Response::json($json);
            // }

            if (!$object->validateComboCampaigns($request->combo_campaigns)) {
                DB::rollBack();
                $json->success = false;
                $json->message = "Chương trình khuyến mại không hợp lệ";
                return Response::json($json);
            }

            $object->syncPromotions($request->promotions);

            $object->syncProducts($request->products);

            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            $object->syncCosts($costs);

            $object->syncComboCampaigns($request->combo_campaigns);

            $payment = ContractProcessPayment::where('contract_id', $object->id)->first();
            $payment->amount = $object->payed_cost;
            $payment->save();

            $message = '';

            if ($status == 2) {
                $notification = new Notification();
                $notification->url = route("saleOrder.approve", $object->id, false);
                $notification->content = "Bạn có một đơn hàng mới cần duyệt từ " . Auth::user()->fullname;
                $notification->status = 0;
                $notification->receiver_id = $object->approver_id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_" . $object->approver_id, messageFromNotification($notification));
                $message = "Đơn hàng tạo thành công! Đơn hàng cần được duyệt trước khi có hiệu lực, vui lòng theo dõi thông báo";
            }

            if ($status == 3) {
                $message = "Đơn hàng lưu thành công! Đơn hàng cần được gửi duyệt trước khi có hiệu lực";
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
        $object = SaleOrder::findOrFail($id);
        if (!$object->canView()) return view('not_found');

        $data = SaleOrder::getDataForShow($id);
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getSaleOrderTemplates())->select(['id', 'template', 'name'])->get();
        $dataApprove = [];

        if ($object->canApprove()) {
            $dataApprove = SupportAccountingService::getAccountingInfo($object, SaleOrder::class);
        }

        $object->getLogApproves($object->id, SaleOrder::class);
        $data['log_approves'] = $object->log_approves;

        return view('sale.sale_orders.show', compact(['data', 'object', 'templates', 'dataApprove']));
    }

    public function printExpectAccounting(Request $request, $id)
    {
        $contract = SaleOrder::findOrFail($id);

        DB::beginTransaction();
        try {
            $supportAccounting = new SupportAccounting();

            $template = $supportAccounting->printExpectAccounting($contract, SaleOrder::class, $request);

            return view('print', compact('template'));
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function edit($id)
    {
        $object = SaleOrder::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->with(['currency'])->get();
        $provinces = Province::where('status', 1)->get();
        $brands = Brand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $manufactures = Manufacture::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $origins = Origin::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $groups = Group::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $models = ProductModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $data = SaleOrder::getDataForEdit($object->id);
        $quotations = Quotation::where('created_by', Auth::user()->id)->where('status', 1)->orderBy('created_at', 'desc')->paginate(10);
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getSaleOrderTemplates())->select(['id', 'template', 'name'])->get();
        return view('sale.sale_orders.edit', compact(['accounts', 'data', 'object', 'provinces', 'brands', 'manufactures', 'origins', 'groups', 'quotations', 'models', 'templates']));
    }

    // Xóa đơn hàng
    public function delete($id)
    {
        $object = SaleOrder::findOrFail($id);
        if (!$object->canDelete()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route('saleOrder.index')->with($message);
        }

        $object->removeFromDB();

        $message = array(
            "message" => "Xóa đơn hàng thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('saleOrder.index')->with($message);
    }

    public function accept($id, Request $request)
    {
        $json = new stdClass();
        $object = SaleOrder::findOrFail($id);
        if (!$object->canApprove() || !$object->canValidApprove()) {
            $json->success = false;
            $json->message = "Bạn không đủ quyền!";
            return Response::json($json);
        }

        $validate = Validator::make(
            $request->all(),
            SupportAccounting::getRules()
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Duyệt thất bại!";
            return Response::json($json);
        }


        DB::beginTransaction();
        try {
            $contract_ = clone $object;
            SupportAccountingService::calculate($contract_, SaleOrder::class, $request, true);

            $object->valid_comment = $request->valid_comment;
            $object->approve_comment = $request->comment;
            $object->status = 1;
            $object->approved_date = Carbon::now();
            $object->save();

            // lưu log duyệt hợp đồng
            ContractApproveHistoryService::saveLogApprove($object->id, SaleOrder::class, $request->comment, ContractApproveHistory::DUYET);

            $notification = new Notification();
            $notification->url = route("saleOrder.show", $object->id, false);
            $notification->content = Auth::user()->fullname . " đã duyệt đơn hàng của bạn.";
            $notification->status = 0;
            $notification->receiver_id = $object->created_by;
            $notification->created_by = Auth::user()->id;

            $notification->save();

            Redis::publish("user_notification_" . $object->created_by, messageFromNotification($notification));
            DB::commit();
            $json->success = true;
            $json->message = "Duyệt thành công!";
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function reject(Request $request, $id)
    {
        $json = new stdClass();
        $object = SaleOrder::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Bạn không đủ quyền!";
            return Response::json($json);
        }

        $rule = [
            'comment' => 'required'
        ];

        $translate =
            [
                'comment.required' => 'Bắt buộc phải nhập',
                'comment.max' => 'Không được nhập quá 255 ký tự',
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
            $object->approve_comment = $request->comment;
            $object->status = 3;
            $object->save();

            $support_accounting = SupportAccounting::query()->where([
                'contractable_id' => $object->id,
                'contractable_type' => Contract::class,
            ])->first();

            if ($support_accounting) {
                $support_accounting->status = 2;
                $support_accounting->save();
            }

            $department_employee_ids = EmployeeManageDepartment::query()
                ->where('department_id', $object->employee_create->info->department_id)
                ->pluck('employee_id')
                ->toArray();

            if ($department_employee_ids) {
                $object->approver_id = $object->valid_approver_id = $department_employee_ids[0];
                $object->save();
            }

            $json->success = true;
            $notification = new Notification();
            $notification->url = route("saleOrder.show", $object->id, false);
            $notification->content = Auth::user()->fullname . " không duyệt đơn hàng số <b>" . $object->code . "</b>";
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

    // Xem trước khi duyệt
    public function preview($id)
    {
        $object = SaleOrder::where('id', $id)->firstOrFail();
        $json = new stdClass();
        if (!$object->canView()) {
            $json->success = false;
            return Response::json($json);
        }
        if ($object->template) {
            $template = fillReport($object->template, $object->print_data);
        } else {
            $template = ReportTemplate::where('id', ReportTemplate::DON_HANG_HANG_HOA_THIET_BI_MAU_1)->firstOrFail();
            $template = fillReport($template->template, $object->print_data);
        }
        $template = clearNull($template);

        $json->success = true;
        $json->data = [
            'template' => $template,
        ];
        return Response::json($json);
    }

    public function paymentManage(Request $request, $id)
    {
        $object = SaleOrder::findOrFail($id);
        if (!$object->canManagePayment()) return view('not_found');
        $data = SaleOrder::getDataForPaymentManage($id);
        $templates = [];
        return view('sale.sale_orders.payment_manage', compact(['data', 'templates', 'object']));
    }

    public function changeApprover(SupportAccountingChangeApproverRequest $request, $id)
    {
        $object = SaleOrder::findOrFail($id);
        $json = new stdClass();
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không có quyền chuyển duyệt đơn hàng này!";
            return Response::json($json);
        }

        $new_approver = Employee::find($request->approver_id);
        if (!$new_approver->can('Duyệt hợp đồng')) {
            $json->success = false;
            $json->message = $new_approver->fullname . " không có quyền duyệt đơn hàng!";
            return Response::json($json);
        }

        $approver_role = Role::findOrFail($request->role_id);

        if (!$object->support_accounting) {
            $contract_ = clone $object;
            SupportAccountingService::calculate($contract_, SaleOrder::class, $request);
        }

        $object->approver_id = $request->approver_id;
        $object->valid_approver_id = $request->approver_id;
        $object->approver_role_id = $request->role_id;
        $object->approver_role = $approver_role->display_name;
        $object->approver_changed = 1;
        $object->change_approver_note = $request->note;

        $object->save();

        // lưu log chuyển duyệt hợp đồng
        ContractApproveHistoryService::saveLogApprove($object->id, SaleOrder::class, $request->note, ContractApproveHistory::CHUYEN_DUYET, $request->approver_id);

        $notification = new Notification();
        $notification->url = route("saleOrder.show", $object->id, false);
        $notification->content = "Đơn hàng số <b>" . $object->code . "</b> đã được đổi người duyệt";
        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $object->created_by, messageFromNotification($notification));

        $approver_notification = new Notification();
        $approver_notification->url = route("saleOrder.show", $object->id, false);
        $approver_notification->content = "Bạn có một đơn hàng mới cần duyệt từ " . $object->employee_create->fullname;
        $approver_notification->status = 0;
        $approver_notification->receiver_id = $object->approver_id;
        $approver_notification->created_by = $object->created_by;

        $approver_notification->save();

        Redis::publish("user_notification_" . $object->approver_id, messageFromNotification($approver_notification));

        $json->success = true;
        $json->message = "Chuyển duyệt thành công!";
        return Response::json($json);
    }

    /**
     * @param $id
     * @return Application|Factory|View
     */
    public function print($id)
    {
        $contract = SaleOrder::where('id', $id)->firstOrFail();
        if (!$contract->canView()) return view('not_found');

        if ($contract->template) {
            $template = fillReport($contract->template, $contract->print_data);
        } else {
            $template = ReportTemplate::where('id', ReportTemplate::DON_HANG_HANG_HOA_THIET_BI_MAU_1)->firstOrFail();
            $template = fillReport($template->template, $contract->print_data);
        }

        $template = clearNull($template);
        return view('print', compact('template'));
    }

    /**
     * @param $id
     * @param Request $request
     * @return Application|Factory|View
     */
    public function printSpecifications($id, Request $request)
    {
        $contract = SaleOrder::where('id', $id)->firstOrFail();
        if (!$contract->canView()) return view('not_found');
        $template = ReportTemplate::where('id', ReportTemplate::DON_HANG_THONG_SO_KY_THUAT)->firstOrFail();
        $template = fillReport($template->template, $contract->getPrintSpecifications());
        $template = clearNull($template);
        return view($request->print_type == 'landscape' ? 'print_landscape' : 'print', compact('template'));
    }

    public function printAcceptanceDeliveryReport(Request $request, $id)
    {
        $object = SaleOrder::where('id', $id)->firstOrFail();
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
     * @return Application|Factory|View
     * màn duyệt mới
     */
    public function approve($id)
    {
        $object = SaleOrder::findOrFail($id);
        if (!$object->canView()) return view('not_found');

        $data = SaleOrder::getDataForShow($id);
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getSaleOrderTemplates())->select(['id', 'template', 'name'])->get();

        $dataApprove = SupportAccountingService::getAccountingInfo($object, SaleOrder::class);

        $object->getLogApproves($object->id, SaleOrder::class);
        $data['log_approves'] = $object->log_approves;

        return view('sale.sale_orders.approve', compact(['data', 'object', 'templates', 'dataApprove']));
    }

    /**
     * @param SupportAccountingChangeApproverRequest $request
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     * chuyển duyệt trong màn approve
     */
    public function changeApprover2(SupportAccountingChangeApproverRequest $request, $id)
    {
        $object = SaleOrder::findOrFail($id);
        $json = new stdClass();

        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không có quyền chuyển duyệt đơn hàng này!";
            return Response::json($json);
        }

        $new_approver = Employee::find($request->approver_id);
        if (!$new_approver->can('Duyệt hợp đồng')) {
            $json->success = false;
            $json->message = $new_approver->fullname . " không có quyền duyệt đơn hàng!";
            return Response::json($json);
        }

        $approver_role = Role::findOrFail($request->role_id);

        $contract_ = clone $object;
        SupportAccountingService::calculate($contract_, SaleOrder::class, $request);

        $object->approver_id = $request->approver_id;
        $object->valid_approver_id = $request->approver_id;
//        $object->approver_role_id = $request->role_id;
//        $object->approver_role = $approver_role->display_name;
        $object->approver_changed = 1;
        $object->change_approver_note = $request->note;

        $object->save();

        // lưu log chuyển duyệt hợp đồng
        ContractApproveHistoryService::saveLogApprove($object->id, SaleOrder::class, $request->note, ContractApproveHistory::CHUYEN_DUYET, $request->approver_id);

        $notification = new Notification();
        $notification->url = route("saleOrder.approve", $object->id, false);
        $notification->content = "Đơn hàng số <b>" . $object->code . "</b> đã được đổi người duyệt";
        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $object->created_by, messageFromNotification($notification));

        $approver_notification = new Notification();
        $approver_notification->url = route("saleOrder.approve", $object->id, false);
        $approver_notification->content = "Bạn có một đơn hàng mới cần duyệt từ " . $object->employee_create->fullname;
        $approver_notification->status = 0;
        $approver_notification->receiver_id = $object->approver_id;
        $approver_notification->created_by = $object->created_by;

        $approver_notification->save();

        Redis::publish("user_notification_" . $object->approver_id, messageFromNotification($approver_notification));

        $json->success = true;
        $json->message = "Chuyển duyệt thành công!";
        return Response::json($json);
    }

}

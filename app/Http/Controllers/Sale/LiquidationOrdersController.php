<?php

namespace App\Http\Controllers\Sale;

use App\Contract;
use App\Employee;
use App\Http\Controllers\Controller;
use App\Model\Common\CompanyAccount;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\Notification;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\ContractAccounting;
use App\Model\Sale\ContractApproveHistory;
use App\Model\Sale\ContractProcessPayment;
use App\Model\Sale\Customer;
use App\Model\Sale\LiquidationOrder;
use App\Model\Sale\LiquidationQuotation;
use App\Model\Sale\RuleContract;
use App\Model\Sale\SaleOrder;
use App\Model\Sale\SupportAccounting;
use App\Product;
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
use Response;
use Spatie\Permission\Models\Role;
use stdClass;
use Validator;

class LiquidationOrdersController extends Controller
{
    public function index(Request $request)
    {
		$type = $request->type ?: 'index';
        return view('sale.liquidation_orders.index', compact(['type']));
    }

    public function create()
    {
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->with(['currency'])->get();
        $quotations = LiquidationQuotation::where('created_by', Auth::user()->id)
            ->where('status', 1)
            ->where('quotation_type', LiquidationQuotation::THANH_LY)
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        $provinces = Province::where('status', 1)->get();
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getLiquidationOrderTemplates())->select(['id', 'template', 'name'])->get();
        return view('sale.liquidation_orders.create', compact(['accounts', 'quotations', 'provinces', 'templates']));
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
            'warehouse_liquidation_id' => 'required|exists:warehouses,id'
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
            'customer_deputy_id.required' => 'Bắt buộc phải chọn',
            'note.max' => 'Nhập tối đa 255 ký tự',
            'warehouse_liquidation_id.required' => 'Bắt buộc phải chọn'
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

        $quotation = LiquidationQuotation::findOrFail($request->quotation_id);

        if (!$quotation->canCreateLiquidationOrder()) {
            $json->success = false;
            $json->message = "Báo giá không thể lập đơn hàng thúc đẩy bán!";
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
            $object = new LiquidationOrder();
            $object->count = 0;
            $object->code = randomString(20);

            $object->price_type = 1;
			$object->gara_name = $quotation->gara_name;
			$object->customer_mobile = $quotation->customer_mobile;
			$object->customer_short_name = $quotation->customer_short_name;
			$object->customer_fax = $quotation->customer_fax;

            $object->type = LiquidationOrder::DON_HANG_THANH_LY;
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
            $object->commission_cost_percent = $request->commission_cost_percent;
            $object->commission_cost = $request->commission_cost;
			$object->total_cost_before_liquidation = $request->total_cost_before_liquidation;
			$object->total_liquidation_sale = $request->total_liquidation_sale;
            $object->total_cost = $request->total_cost;
            $object->cost_after_sale = $request->cost_after_sale;
            $object->cost_after_commission = $request->cost_after_commission;
			$object->sum_cost_before_discount = $request->sum_cost_before_discount ?: 0;
			$object->sum_cost_after_discount = $request->sum_cost_after_discount ?: 0;
			$object->sum_cost = $request->sum_cost ?: 0;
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
            $object->template = $request->template ?: '';
            $object->note = $request->note;
            $object->created_by = Auth::user()->id;
            $object->department_id = Auth::user()->info->department_id;
            $object->department_name = Auth::user()->info->department->name;
            $object->valid_approver_id = $request->approver_id;
            $object->warehouse_liquidation_id = $request->warehouse_liquidation_id;
            $object->guarantee = $request->guarantee;
            $object->save();

            $object->generateCode();

            $object->quotations()->sync([$request->quotation_id => ['index' => 0]]);

            $object->syncProducts($request->products);

            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            $object->syncCosts($costs);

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
//                $notification->url = route("liquidationOrder.show", $object->id, false);
                $notification->url = route("liquidationOrder.approve", $object->id, false);
                $notification->content = "Bạn có một đơn hàng thúc đẩy bán mới cần duyệt từ " . Auth::user()->fullname;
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
            'warehouse_liquidation_id' => 'required|exists:warehouses,id'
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
            'note.max' => 'Nhập tối đa 255 ký tự',
            'customer_deputy_id.required' => 'Bắt buộc phải chọn',
            'warehouse_liquidation_id.required' => 'Bắt buộc phải chọn'
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();
        $object = LiquidationOrder::findOrFail($id);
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
            $object->deputy_name = $request->deputy_name ?: '';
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
            $object->sale_invoice = $request->sale_invoice ?: 0;
            $object->sale_invoice_percent = $request->sale_invoice_percent ?: 0;
            $object->commission_cost_percent = $request->commission_cost_percent;
            $object->commission_cost = $request->commission_cost;
			$object->total_cost_before_liquidation = $request->total_cost_before_liquidation;
			$object->total_liquidation_sale = $request->total_liquidation_sale;
            $object->total_cost = $request->total_cost;
            $object->cost_after_sale = $request->cost_after_sale;
            $object->cost_after_commission = $request->cost_after_commission;
			$object->sum_cost_before_discount = $request->sum_cost_before_discount ?: 0;
			$object->sum_cost_after_discount = $request->sum_cost_after_discount ?: 0;
			$object->sum_cost = $request->sum_cost ?: 0;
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
            $object->warehouse_liquidation_id = $request->warehouse_liquidation_id;
            $object->guarantee = $request->guarantee;
            $object->template = $request->template ?: '';
            $object->save();

            $object->syncProducts($request->products);

            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            $object->syncCosts($costs);

            $payment = ContractProcessPayment::where('contract_id', $object->id)->first();
            $payment->amount = $object->payed_cost;
            $payment->save();

            $message = '';

            if ($status == 2) {
                $notification = new Notification();
//                $notification->url = route("liquidationOrder.show", $object->id, false);
                $notification->url = route("liquidationOrder.approve", $object->id, false);
                $notification->content = "Bạn có một đơn hàng thúc đẩy bán mới cần duyệt từ " . Auth::user()->fullname;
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
        $object = LiquidationOrder::findOrFail($id);
        if (!$object->canView()) {
            return view('not_found');
        }
        $data = LiquidationOrder::getDataForShow($id);
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getLiquidationOrderTemplates())->select(['id', 'template', 'name'])->get();
        $dataApprove = [];
        if ($object->canApprove() ) {
            $dataApprove = SupportAccountingService::getAccountingInfo($object, LiquidationOrder::class);
        }

        $object->getLogApproves($object->id, LiquidationOrder::class);
        $data['log_approves'] = $object->log_approves;

        return view('sale.liquidation_orders.show', compact(['data', 'object', 'templates', 'dataApprove']));
    }

    public function edit($id)
    {
        $object = LiquidationOrder::findOrFail($id);
        if (!$object->canEdit()) {
            return view('not_found');
        }
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->with(['currency'])->get();
        $provinces = Province::where('status', 1)->get();
        $data = LiquidationOrder::getDataForEdit($object->id);
        $quotations = LiquidationQuotation::where('created_by', Auth::user()->id)->where('status', 1)->orderBy('created_at',
            'desc')->paginate(10);
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getLiquidationOrderTemplates())->select(['id', 'template', 'name'])->get();
        return view('sale.liquidation_orders.edit', compact([
            'accounts',
            'data',
            'object',
            'provinces',
            'quotations',
            'templates'
        ]));
    }

    // Xóa đơn hàng
    public function delete($id)
    {
        $object = LiquidationOrder::findOrFail($id);
        if (!$object->canEdit()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route('liquidationOrder.index')->with($message);
        }

        $object->removeFromDB();

        $message = array(
            "message" => "Xóa đơn hàng thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('liquidationOrder.index')->with($message);
    }

    public function accept($id, Request $request)
    {
        $json = new stdClass();
        $object = LiquidationOrder::findOrFail($id);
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

        foreach ($object->products as $product) {
            $stock = Product::getStockDetail($product->product_id, $object->warehouse_liquidation_id, $product->unit_id, Auth::id());
            if (!$stock || $stock->in_stock < $product->quantity) {
                $json->success = false;
                $json->message = "Số lượng sản phẩm trong kho không đủ, vui lòng kiểm tra lại.";
                return Response::json($json);
            }
        }

        DB::beginTransaction();
        try {
            $contract_ = clone $object;
            SupportAccountingService::calculate($contract_, LiquidationOrder::class, $request, true);

            $object->valid_comment = $request->valid_comment;
            $object->approve_comment = $request->comment;
            $object->status = 1;
            $object->approved_date = Carbon::now();
            $object->save();

            $object->prepickAll();

            // lưu log duyệt hợp đồng
            ContractApproveHistoryService::saveLogApprove($object->id, LiquidationOrder::class, $request->comment, ContractApproveHistory::DUYET);

            $notification = new Notification();
            $notification->url = route("liquidationOrder.show", $object->id, false);
            $notification->content = Auth::user()->fullname . " đã duyệt đơn hàng thúc đẩy bán của bạn.";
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
        $object = LiquidationOrder::findOrFail($id);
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
            $notification->url = route("liquidationOrder.show", $object->id, false);
            $notification->content = Auth::user()->fullname . " không duyệt đơn hàng thúc đẩy bán số <b>" . $object->code . "</b>";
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
        $object = LiquidationOrder::where('id', $id)->firstOrFail();
        $json = new stdClass();
        if (!$object->canView()) {
            $json->success = false;
            return Response::json($json);
        }
        $template = $object->print_template;

        $json->success = true;
        $json->data = [
            'template' => $template,
        ];
        return Response::json($json);
    }

    public function paymentManage(Request $request, $id)
    {
        $object = LiquidationOrder::findOrFail($id);
        if (!$object->canManagePayment()) {
            return view('not_found');
        }
        $data = LiquidationOrder::getDataForPaymentManage($id);
        $templates = [];
        return view('sale.liquidation_orders.payment_manage', compact(['data', 'templates', 'object']));
    }

    public function changeApprover(Request $request, $id)
    {
        $object = LiquidationOrder::findOrFail($id);
        $json = new stdClass();
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không có quyền chuyển duyệt đơn hàng này!";
            return Response::json($json);
        }

        $validate = Validator::make(
            $request->all(),
            [
                'approver_id' => 'required|exists:employees,id',
                'role_id' => 'required|exists:roles,id',
                'note' => 'required',
                'market_development_percent' => 'required|numeric|min:0|max:100',
                'market_development_cost' => 'required|numeric|min:0|max:999999999',
                'commission_get_percent' => 'required|numeric|min:0|max:100',
                'commission_get' => 'required|numeric|min:0|max:999999999',
                'total_commission_get' => 'required|numeric|min:0|max:999999999',
                'tndn_tax' => 'required|numeric|min:0|max:100',
                'cptt_tax' => 'required|numeric|min:0|max:100'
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
            $json->message = "Chuyển duyệt thất bại!";
            return Response::json($json);
        }

        $new_approver = Employee::find($request->approver_id);
        if (!$new_approver->can('Duyệt hợp đồng')) {
            $json->success = false;
            $json->message = $new_approver->fullname . " không có quyền duyệt đơn hàng!";
            return Response::json($json);
        }

        $approver_role = Role::findOrFail($request->role_id);

        $object->approver_id = $request->approver_id;
        $object->valid_approver_id = $request->approver_id;
        $object->approver_role_id = $request->role_id;
        $object->approver_role = $approver_role->display_name;
        $object->approver_changed = 1;
        $object->change_approver_note = $request->note;

        $object->save();

        // lưu log chuyển duyệt hợp đồng
        ContractApproveHistoryService::saveLogApprove($object->id, LiquidationOrder::class, $request->note, ContractApproveHistory::CHUYEN_DUYET, $request->approver_id);

        $contract_ = clone $object;
        SupportAccountingService::calculate($contract_, LiquidationOrder::class, $request);

        $notification = new Notification();
        $notification->url = route("liquidationOrder.show", $object->id, false);
        $notification->content = "Đơn hàng số <b>" . $object->code . "</b> đã được đổi người duyệt";
        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $object->created_by, messageFromNotification($notification));

        $approver_notification = new Notification();
        $approver_notification->url = route("liquidationOrder.show", $object->id, false);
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
     * @param Request $request
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     * chuyển duyệt trong màn approve
     */
    public function changeApprover2(Request $request, $id)
    {
        $object = LiquidationOrder::findOrFail($id);
        $json = new stdClass();
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Không có quyền chuyển duyệt đơn hàng này!";
            return Response::json($json);
        }

        $validate = Validator::make(
            $request->all(),
            [
                'approver_id' => 'required|exists:employees,id',
                'role_id' => 'required|exists:roles,id',
                'note' => 'required',
                'market_development_percent' => 'required|numeric|min:0|max:100',
                'market_development_cost' => 'required|numeric|min:0|max:999999999',
                'commission_get_percent' => 'required|numeric|min:0|max:100',
                'commission_get' => 'required|numeric|min:0|max:999999999',
                'total_commission_get' => 'required|numeric|min:0|max:999999999',
                'tndn_tax' => 'required|numeric|min:0|max:100',
                'cptt_tax' => 'required|numeric|min:0|max:100'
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
            $json->message = "Chuyển duyệt thất bại!";
            return Response::json($json);
        }

        $new_approver = Employee::find($request->approver_id);
        if (!$new_approver->can('Duyệt hợp đồng')) {
            $json->success = false;
            $json->message = $new_approver->fullname . " không có quyền duyệt đơn hàng!";
            return Response::json($json);
        }

        $approver_role = Role::findOrFail($request->role_id);

        $object->approver_id = $request->approver_id;
        $object->valid_approver_id = $request->approver_id;
//        $object->approver_role_id = $request->role_id;
//        $object->approver_role = $approver_role->display_name;
        $object->approver_changed = 1;
        $object->change_approver_note = $request->note;

        $object->save();

        // lưu log chuyển duyệt hợp đồng
        ContractApproveHistoryService::saveLogApprove($object->id, LiquidationOrder::class, $request->note, ContractApproveHistory::CHUYEN_DUYET, $request->approver_id);

        $contract_ = clone $object;
        SupportAccountingService::calculate($contract_, LiquidationOrder::class, $request);

        $notification = new Notification();
        $notification->url = route("liquidationOrder.approve", $object->id, false);
        $notification->content = "Đơn hàng số <b>" . $object->code . "</b> đã được đổi người duyệt";
        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $object->created_by, messageFromNotification($notification));

        $approver_notification = new Notification();
        $approver_notification->url = route("liquidationOrder.approve", $object->id, false);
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
    public function print($id) {
        $contract = LiquidationOrder::where('id', $id)->firstOrFail();
        if (!$contract->canView()) return view('not_found');
        if ($contract->template) {
            $template = fillReport($contract->template, $contract->print_data);
        } else {
            $template = ReportTemplate::where('id', ReportTemplate::DON_HANG)->firstOrFail();
            $template = fillReport($template->template, $contract->print_data);
        }
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    /**
     * @param Request $request
     * @param $id
     * @return Application|Factory|View
     */
    public function printExpectAccounting(Request $request, $id)
    {
        $contract = LiquidationOrder::findOrFail($id);

        DB::beginTransaction();
        try {
            $supportAccounting = new SupportAccounting();

            $template = $supportAccounting->printExpectAccounting($contract, LiquidationOrder::class, $request);
            return view('print', compact('template'));
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    /**
     * @param $id
     * @return Application|Factory|View
     * màn duyệt mới
     */
    public function approve($id)
    {
        $object = LiquidationOrder::findOrFail($id);
        if (!$object->canView()) {
            return view('not_found');
        }
        $data = LiquidationOrder::getDataForShow($id);
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getLiquidationOrderTemplates())->select(['id', 'template', 'name'])->get();
        $dataApprove = [];
        $dataApprove = SupportAccountingService::getAccountingInfo($object, LiquidationOrder::class);
        $object->getLogApproves($object->id, LiquidationOrder::class);
        $data['log_approves'] = $object->log_approves;

        $no_comment = true;

        return view('sale.liquidation_orders.approve', compact(['data', 'object', 'templates', 'dataApprove', 'no_comment']));
    }

}

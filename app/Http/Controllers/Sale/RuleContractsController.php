<?php

namespace App\Http\Controllers\Sale;

use App\Model\Common\EmployeeManageDepartment;
use App\Model\Sale\ContractApproveHistory;
use App\Model\Sale\ContractProcessPayment;
use App\Model\Sale\ContractPromotion;
use App\Model\Sale\Customer;
use App\Employee;
use App\Model\Common\Nation;
use App\Model\Product\ProductCategory;
use App\Model\Sale\SupportAccounting;
use App\Quotation;
use App\Model\Sale\QuotationProduct;
use App\Model\Product\TmpProduct;
use App\Services\PrintTemplate\RulerContractPrint;
use App\Services\Sale\ContractApproveHistoryService;
use App\Services\Sale\SupportAccountingService;
use Illuminate\Http\Request;
use App\Model\Product\Origin;
use App\Model\Product\Unit;
use App\Model\Product\Unittech;
use League\Flysystem\Exception;
use Validator;
use Auth;
use Illuminate\Validation\Rule;
use App\Model\Product\Brand;
use App\Model\Product\Manufacture;
use App\Model\Product\Group;
use App\Model\Product\Category;
use App\Product;
use App\Model\Common\Province;
use App\Contract;
use App\Model\Sale\RuleContract;
use App\Model\Common\Department;
use App\Model\Common\Company;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Config;
use Spatie\Permission\Models\Role;
use \stdClass;
use Response;
use DB;
use \Carbon\Carbon;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;
use \PhpOffice\PhpWord\TemplateProcessor;
use App\ExcelExports\ContractList;
use App\ExcelExports\ContractExtraContent;
use App\ExcelExports\ContractExtraContentPromotion;
use App\ExcelExports\ContractExtraContentProduct;
use FastPDF;
use App\Model\Sale\ContractProduct;
use App\Model\Sale\ContractHasQuotation;
use App\Model\Product\ProductModel;
use App\Http\Controllers\Controller;

class RuleContractsController extends Controller
{
    public function index(Request $request)
    {
		$type = $request->type ?: 'index';
        return view('sale.rule_contracts.index', compact(['type']));
    }

    public function create() {
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->with(['currency'])->get();
        $quotations = Quotation::where('created_by', Auth::user()->id)->where('status', 1)->orderBy('created_at', 'desc')->paginate(10);
        $provinces = Province::where('status', 1)->get();

        return view('sale.rule_contracts.create',  compact(['accounts', 'quotations', 'provinces']));
    }

    public function store(Request $request) {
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
            'template' => 'required',
            'contract_type' => 'required',
            'credit_limit' => 'nullable|numeric|min:0|max:999999999999',
            'payment_method' => 'required|in:1,2,3,4',
            'payment_method_content' => 'required',
            'payment_slow_limit' => 'nullable|required_if:payment_method,2|numeric|min:0',
            'duration_payment_day' => 'nullable|required_if:payment_method,1,2,4|numeric|min:0|max:31',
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
            'products.*.adjusted_price' => 'required|numeric|min:1|max:999999999999'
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
            'template.required' => 'Bắt buộc phải nhập',
            'contract_type.required' => 'Bắt buộc phải chọn',
            'customer_deputy_id.required' => 'Bắt buộc phải chọn',
            'note.max' => 'Nhập tối đa 255 ký tự',
            'payment_method.required' => 'Bắt buộc phải chọn',
            'payment_method_content.required' => 'Bắt buộc phải nhập',
            'payment_slow_limit.required_if' => 'Bắt buộc phải chọn',
            'duration_payment_day.required_if' => 'Bắt buộc phải nhập',
            'duration_payment_day.min' => 'Không hợp lệ',
            'duration_payment_day.max' => 'Không hợp lệ',
            'products.*.adjusted_price.required' => 'Bắt buộc phải nhập',
            'products.*.adjusted_price.min' => 'Bắt buộc phải nhập',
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

        $quotation = Quotation::findOrFail($request->quotation_id);

        if (!$quotation->canCreateRuleContract()) {
            $json->success = false;
            $json->message = "Báo giá không hợp lệ!";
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
            $object = new RuleContract();
            $object->count = 0;
            $object->code = randomString(20);

            $object->price_type = $quotation->price_type;
			$object->gara_name = $quotation->gara_name;
			$object->customer_mobile = $quotation->customer_mobile;
			$object->customer_short_name = $quotation->customer_short_name;
			$object->customer_fax = $quotation->customer_fax;

            $object->type = RuleContract::HOP_DONG_NGUYEN_TAC;
            $object->customer_id = $quotation->customer_id;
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
            $object->delivery_cost_before_discount = $quotation->delivery_cost;
			$object->delivery_cost_discount_percent = 0;
			$object->delivery_cost_discount = 0;
            $object->delivery_cost = $object->delivery_cost_before_discount - $object->delivery_cost_discount;
			$object->delivery_cost_extra = 0;
            $object->sale_invoice = 0;
            $object->sale_invoice_percent = 0;
            $object->total_extra_cost = 0;
            $object->vat_extra_cost_percent = 0;
            $object->vat_extra_cost = 0;
            $object->commission_cost_percent = 0;
            $object->commission_cost = 0;
            $object->sum_adjusted = $request->sum_adjusted;
            $object->total_cost = $request->total_cost;
            $object->cost_after_sale = $request->cost_after_sale;
            $object->cost_after_commission = $request->cost_after_commission;
            $object->cost_before_vat = $request->cost_before_vat;
            $object->vat_percent = $request->vat_percent;
            $object->vat_cost = $request->vat_cost;
            $object->payed_cost = $request->payed_cost;
            $object->approver_id = $request->approver_id;
            $object->code_input = '';
            $object->discount = 0;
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
            $object->created_by =  Auth::user()->id;
            $object->department_id = Auth::user()->info->department_id;
            $object->department_name = Auth::user()->info->department->name;
            $object->valid_approver_id = $request->approver_id;

            $object->credit_limit = $request->credit_limit;
            $object->payment_method = $request->payment_method;
            $object->payment_method_content = $request->payment_method_content;
            $object->payment_slow_limit = $request->payment_slow_limit;
            $object->duration_payment_day = $request->duration_payment_day;
            $object->guarantee = $request->guarantee;
            $object->save();

            $object->generateCode();

            $object->quotations()->sync([$request->quotation_id => ['index' => 0]]);

            $object->syncProducts($request->products);

            $message = '';

            if($status == 2) {
                $notification = new Notification();
//                $notification->url = route("ruleContract.show", $object->id, false);
                $notification->url = route("ruleContract.approver", $object->id, false);
                $notification->content = "Bạn có một hợp đồng nguyên tắc cần duyệt từ ".Auth::user()->fullname;
                $notification->status = 0;
                $notification->receiver_id = $object->approver_id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_".$object->approver_id, messageFromNotification($notification));
                $message = "Hợp đồng tạo thành công! Hợp đồng cần được duyệt trước khi có hiệu lực, vui lòng theo dõi thông báo";
            }

            if($status == 3) {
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

    public function update($id, Request $request) {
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
            'template' => 'required',
            'contract_type' => 'required',
            'credit_limit' => 'nullable|numeric|min:0|max:999999999999',
            'payment_method' => 'required|in:1,2,3,4',
            'payment_method_content' => 'nullable',
            'payment_slow_limit' => 'nullable|required_if:payment_method,2|numeric|min:0',
            'duration_payment_day' => 'nullable|required_if:payment_method,1,2,4|numeric|min:0|max:31',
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
            'products.*.adjusted_price' => 'required|numeric|min:1|max:999999999999',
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
            'promotions.*.unit_id.required' => 'Bắt buộc phải chọn',
            'promotions.*.quantity.min' => 'Không hợp lệ',
            'promotions.*.quantity.max' => 'Không hợp lệ',
            'promotions.*.quantity.not_in' => 'Không hợp lệ',
            'promotions.*.quantity.numeric' => 'Không hợp lệ',
            'note.max' => 'Nhập tối đa 255 ký tự',
            'template.required' => 'Bắt buộc phải nhập',
            'contract_type.required' => 'Bắt buộc phải chọn',
            'customer_deputy_id.required' => 'Bắt buộc phải chọn',
            'payment_method.required' => 'Bắt buộc phải chọn',
            'payment_slow_limit.required_if' => 'Bắt buộc phải chọn',
            'products.*.adjusted_price.required' => 'Bắt buộc phải nhập',
            'products.*.adjusted_price.min' => 'Bắt buộc phải nhập',
            'duration_payment_day.required_if' => 'Bắt buộc phải nhập',
            'duration_payment_day.min' => 'Không hợp lệ',
            'duration_payment_day.max' => 'Không hợp lệ',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();
        $object = RuleContract::findOrFail($id);
        if ($validate->fails() || !$object->canEdit()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa thất bại!";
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
            $object->sale_invoice = 0;
            $object->sale_invoice_percent = 0;
            $object->commission_cost_percent = 0;
            $object->commission_cost = 0;
            $object->sum_adjusted = $request->sum_adjusted;
            $object->total_cost = $request->total_cost;
            $object->cost_after_sale = $request->cost_after_sale;
            $object->cost_after_commission = $request->cost_after_commission;
            $object->cost_before_vat = $request->cost_before_vat;
            $object->vat_percent = $request->vat_percent;
            $object->vat_cost = $request->vat_cost;
            $object->payed_cost = $request->payed_cost;
            $object->approver_id = $request->approver_id;
            $object->discount = 0;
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
            $object->contract_type = $request->contract_type;
            $object->template = $request->template;
            $object->department_id = Auth::user()->info->department_id;
            $object->department_name = Auth::user()->info->department->name;
            $object->valid_approver_id = $request->approver_id;

            $object->credit_limit = $request->credit_limit;
            $object->payment_method = $request->payment_method;
            $object->payment_method_content = $request->payment_method_content;
            $object->payment_slow_limit = $request->payment_slow_limit;
            $object->duration_payment_day = $request->duration_payment_day;
            $object->guarantee = $request->guarantee;

            $object->save();

            $object->syncProducts($request->products);

            $message = '';

            if($status == 2) {
                $notification = new Notification();
                $notification->url = route("ruleContract.approver", $object->id, false);
                $notification->content = "Bạn có một hợp đồng nguyên tắc cần duyệt từ ".Auth::user()->fullname;
                $notification->status = 0;
                $notification->receiver_id = $object->approver_id;
                $notification->created_by = Auth::user()->id;

                $notification->save();

                Redis::publish("user_notification_".$object->approver_id, messageFromNotification($notification));
                $message = "Hợp đồng tạo thành công! Hợp đồng cần được duyệt trước khi có hiệu lực, vui lòng theo dõi thông báo";
            }

            if($status == 3) {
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

    public function show($id) {
        $object = RuleContract::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = RuleContract::getDataForShow($id);
        $dataApprove = [];
        if ($object->canApprove() ) {
            $dataApprove = SupportAccountingService::getAccountingInfo($object, RuleContract::class);
        }

        $object->getLogApproves($object->id, RuleContract::class);
        $data['log_approves'] = $object->log_approves;

        return view('sale.rule_contracts.show',  compact(['data', 'object', 'dataApprove']));
    }

    public function edit($id) {
        $object = RuleContract::findOrFail($id);
        if (!$object->canEdit()) return view('not_found');
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->with(['currency'])->get();
        $provinces = Province::where('status', 1)->get();

        $data = RuleContract::getDataForEdit($object->id);

        $quotations = Quotation::where('created_by', Auth::user()->id)->where('status', 1)->orderBy('created_at', 'desc')->paginate(10);

        return view('sale.rule_contracts.edit',  compact(['accounts', 'data', 'object', 'provinces', 'quotations']));
    }

    public function delete($id) {
        $object = RuleContract::findOrFail($id);
        if (!$object->canEdit()) {
            $message = array(
                "message" => "Không thể xóa!",
                "alert-type" => "warning"
            );
            return redirect()->route('ruleContract.index')->with($message);
        }

        $object->removeFromDB();

        $message = array(
            "message" => "Xóa hợp đồng thành công!",
            "alert-type" => "success"
        );
        return redirect()->route('ruleContract.index')->with($message);
    }

    public function approve($id, Request $request) {
        $json = new stdClass();
        $object = RuleContract::findOrFail($id);
        if (!$object->canApprove()) {
            $json->success = false;
            $json->message = "Bạn không đủ quyền!";
            return Response::json($json);
        }

        $rules = [
            'status' => 'required|in:1,3',
            'comment' => [
                Rule::requiredIf($request->status == 3),
            ],
        ];

        if ($request->status == 1) {
            $rules = array_merge($rules, [
                'market_development_percent' => 'required|numeric|min:0|max:100',
                'market_development_cost' => 'required|numeric|min:0|max:999999999',
                'commission_get_percent' => 'required|numeric|min:0|max:100',
                'commission_get' => 'required|numeric|min:0|max:999999999',
                'total_commission_get' => 'required|numeric|min:0|max:999999999',
                'tndn_tax' => 'required|numeric|min:0|max:100',
                'cptt_tax' => 'required|numeric|min:0|max:100'
            ]);
        }

        $validate = Validator::make(
            $request->all(),
            $rules,
            [
                'comment.required' => 'Bắt buộc phải nhập',
            ]
        );

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Duyệt thất bại!";
            return Response::json($json);
        }
        $contract_ = clone $object;

        if($request->status != 3) {
            SupportAccountingService::calculate($contract_, RuleContract::class, $request, true);
        } else {
            $support_accounting = SupportAccounting::query()->where([
                'contractable_id' => $object->id,
                'contractable_type' => Contract::class,
            ])->first();

            if ($support_accounting) {
                $support_accounting->status = 2;
                $support_accounting->save();
            }
        }

        $object->status = $request->status;
        $object->approve_comment = $request->comment;
        if ($object->status == 1) $object->approved_date = Carbon::now();
        $object->save();

        // lưu log duyệt hợp đồng
        ContractApproveHistoryService::saveLogApprove($object->id, RuleContract::class, $request->comment, ContractApproveHistory::DUYET);

        $notification = new Notification();
        $notification->url = route("ruleContract.show", $object->id, false);
        if ($object->status == 1) {
            $notification->content = Auth::user()->fullname." đã duyệt hợp đồng nguyên tắc của bạn.";
        } else {
            $notification->content = Auth::user()->fullname." không duyệt hợp đồng nguyên tắc của bạn.";

            $department_employee_ids = EmployeeManageDepartment::query()
                ->where('department_id', $object->employee_create->info->department_id)
                ->pluck('employee_id')
                ->toArray();

            if ($department_employee_ids) {
                $object->approver_id = $object->valid_approver_id = $department_employee_ids[0];
                $object->save();
            }
        }

        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_".$object->created_by, messageFromNotification($notification));

        $json->success = true;
        $json->message = "Thao tác thành công!";
        return Response::json($json);
    }

    public function changeApprover(Request $request, $id)
    {
        $object = RuleContract::findOrFail($id);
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
        $object->approver_changed = 1;

        $object->save();

        // lưu log chuyển duyệt hợp đồng
        ContractApproveHistoryService::saveLogApprove($object->id, RuleContract::class, $request->note, ContractApproveHistory::CHUYEN_DUYET, $request->approver_id);

        $contract_ = clone $object;
        SupportAccountingService::calculate($contract_, RuleContract::class, $request);

        $notification = new Notification();
        $notification->url = route("ruleContract.show", $object->id, false);
        $notification->content = "Hợp đồng nguyên tắc <b>" . $object->code . "</b> đã được đổi người duyệt";
        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $object->created_by, messageFromNotification($notification));

        $approver_notification = new Notification();
        $approver_notification->url = route("ruleContract.show", $object->id, false);
        $approver_notification->content = "Bạn có một hợp đồng nguyên tắc mới cần duyệt từ " . $object->employee_create->fullname;
        $approver_notification->status = 0;
        $approver_notification->receiver_id = $object->approver_id;
        $approver_notification->created_by = $object->created_by;

        $approver_notification->save();

        Redis::publish("user_notification_" . $object->approver_id, messageFromNotification($approver_notification));

        $json->success = true;
        $json->message = "Chuyển duyệt hợp đồng thành công!";
        return Response::json($json);
    }

    // Xem trước mẫu in cho màn edit + show
    public function preview($id, Request $request) {
        $object = RuleContract::where('id', $id)->firstOrFail();
        $json = new stdClass();

        if (!$object->canView()) {
            $json->success = false;
            return Response::json($json);
        }

        $template = (new RulerContractPrint())->getPrintTemplateTmpAttribute($object, $request->template);

        $json->success = true;
        $json->data = [
            'template' => $template,
        ];

        return Response::json($json);
    }

    // xem trước mẫu in màn cho màn tạo
    public function previewForCreate(Request $request) {
        $json = new stdClass();

        $result = (new RulerContractPrint())->getDataForPreview($request->data);
        $template = fillReport($request->template, $result);
        $template = clearNull($template);

        $json->success = true;
        $json->data = [
            'template' => $template,
        ];

        return Response::json($json);
    }

    public function printExtraContentProduct($id) {
        $object = RuleContract::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = fillReport($object->extra_content_template, $object->extra_content_product);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    /**
     * @param $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     * màn duyệt mới
     */
    public function approver($id) {
        $object = RuleContract::findOrFail($id);
        if (!$object->canView()) return view('not_found');
        $data = RuleContract::getDataForShow($id);

        $dataApprove = SupportAccountingService::getAccountingInfo($object, RuleContract::class);

        $object->getLogApproves($object->id, RuleContract::class);
        $data['log_approves'] = $object->log_approves;

        return view('sale.rule_contracts.approve',  compact(['data', 'object', 'dataApprove']));
    }

    /**
     * @param Request $request
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     *
     */
    public function changeApprover2(Request $request, $id)
    {
        $object = RuleContract::findOrFail($id);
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
//        $object->approver_role_id = $request->role_id;
//        $object->approver_role = $approver_role->display_name;
        $object->change_approver_note = $request->note;
        $object->approver_changed = 1;

        $object->save();

        // lưu log chuyển duyệt hợp đồng
        ContractApproveHistoryService::saveLogApprove($object->id, RuleContract::class, $request->note, ContractApproveHistory::CHUYEN_DUYET, $request->approver_id);

        $contract_ = clone $object;
        SupportAccountingService::calculate($contract_, RuleContract::class, $request);

        $notification = new Notification();
        $notification->url = route("ruleContract.approver", $object->id, false);
        $notification->content = "Hợp đồng nguyên tắc <b>" . $object->code . "</b> đã được đổi người duyệt";
        $notification->status = 0;
        $notification->receiver_id = $object->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $object->created_by, messageFromNotification($notification));

        $approver_notification = new Notification();
        $approver_notification->url = route("ruleContract.approver", $object->id, false);
        $approver_notification->content = "Bạn có một hợp đồng nguyên tắc mới cần duyệt từ " . $object->employee_create->fullname;
        $approver_notification->status = 0;
        $approver_notification->receiver_id = $object->approver_id;
        $approver_notification->created_by = $object->created_by;

        $approver_notification->save();

        Redis::publish("user_notification_" . $object->approver_id, messageFromNotification($approver_notification));

        $json->success = true;
        $json->message = "Chuyển duyệt hợp đồng thành công!";
        return Response::json($json);
    }

    public function printExpectAccounting(Request $request, $id)
    {
        $contract = RuleContract::findOrFail($id);

        DB::beginTransaction();
        try {
            $supportAccounting = new SupportAccounting();

            $template = $supportAccounting->printExpectAccounting($contract, RuleContract::class, $request);

            return view('print', compact('template'));
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function paymentManage(Request $request, $id)
    {
        $object = RuleContract::findOrFail($id);
        if (!$object->canManagePayment()) return view('not_found');
        $data = RuleContract::getDataForPaymentManage($id);

        $templates = [];
        return view('sale.rule_contracts.payment_manage', compact(['data', 'templates', 'object']));
    }

    public function getContractByCustomer(Request $request) {
        $ruleContracts = Contract::query()->where('type', Contract::HOP_DONG_NGUYEN_TAC)
            ->where('customer_id', $request->supplier_id)
            ->get();

        return response()->json(['success' => true, 'data' => $ruleContracts]);
    }
}

<?php

namespace App\Http\Controllers\Sale;

use App\Contract;
use App\CustomClasses\Report;
use App\Employee;
use App\ExcelExports\ContractAccountingExcel;
use App\ExcelExports\ContractExtraContent;
use App\ExcelExports\ContractExtraContentProduct;
use App\ExcelExports\ContractExtraContentPromotion;
use App\ExcelExports\ContractList;
use App\Helpers\CmcS3Helper;
use App\Http\Controllers\Controller;
use App\Http\Requests\Sale\SupportAccountingChangeApproverRequest;
use App\Http\Requests\Sale\SupportAccountingRequest;
use App\Model\Common\Company;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Config;
use App\Model\Common\Department;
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
use App\Model\Product\Unit;
use App\Model\Sale\ContractAccounting;
use App\Model\Sale\ContractApproveHistory;
use App\Model\Sale\ContractHasQuotation;
use App\Model\Sale\ContractProcessPayment;
use App\Model\Sale\ContractProduct;
use App\Model\Sale\ContractPromotion;
use App\Model\Sale\Customer;
use App\Model\Sale\LiquidationContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SupportAccounting;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductPrepickRequest;
use App\Model\Warehouse\ProductPrepickRequestDetail;
use App\Model\Warehouse\WarehouseExportRequestDetail;
use App\Model\Warehouse\WarehousePrepickRequest;
use App\Model\Warehouse\WarehousePrepickRequestDetail;
use App\Product;
use App\Quotation;
use App\Services\Sale\ContractApproveHistoryService;
use App\Services\Sale\ContractService;
use App\Services\Sale\SupportAccountingService;
use Auth;
use Carbon\Carbon;
use DB;
use FastPDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redis;
use Illuminate\Validation\Rule;
use League\Flysystem\Exception;
use PhpOffice\PhpWord\TemplateProcessor;
use Response;
use Spatie\Permission\Models\Role;
use stdClass;
use Validator;
use Yajra\DataTables\DataTables;

class LiquidationContractsController extends Controller
{
    protected $view = 'sale.liquidation_contracts';

	public function index(Request $request)
    {
		$type = $request->type ?: 'index';
        // $templates = ReportTemplate::printAcceptanceDeliveryTemplates();
        $templates = PrintTemplate::printAcceptanceDeliveryTemplates();
        return view($this->view.'.index', compact(['type', 'templates']));
    }

    public function create(Request $request)
    {
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getLiquidationContractTemplates())->select([
            'id',
            'template',
            'name'
        ])->get();
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->with(['currency'])->get();
        $quotations = Quotation::where('created_by', Auth::user()->id)
            ->where('status', 1)
            ->where('quotation_type', Quotation::THANH_LY)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $provinces = Province::where('status', 1)->get();
        $brands = Brand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $manufactures = Manufacture::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $origins = Origin::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $groups = Group::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $models = ProductModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();

        return view($this->view . '.create', compact([
            'templates',
            'accounts',
            'quotations',
            'provinces',
            'brands',
            'manufactures',
            'origins',
            'groups',
            'models'
        ]));
    }

    public function store(Request $request)
    {
        $count = 1;
        if (LiquidationContract::whereYear('created_at',date('Y'))->count() > 0) {
            $count = LiquidationContract::whereYear('created_at',
                    date('Y'))->max('count') + 1;
        }
        $request->request->set('code', generateContractCode($count, $request->code_input, "-TL"));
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
            'contract_promotions.*.unit_id' => 'required|exists:units,id',
            'contract_promotions.*.product_id' => 'required|exists:products,id',
            'contract_promotions.*.quantity' => 'required|numeric|min:0|max:999999999999|not_in:0',

            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|numeric|min:0|max:999999999999|not_in:0',
            'products.*.price' => 'required|numeric|min:0|max:999999999999|not_in:0',
            'products.*.total_amount' => 'required|numeric|min:0|max:999999999999',
            'products.*.extra_cost' => 'nullable|numeric|min:0|max:999999999999',
			'delivery_cost_discount_percent' => 'required|min:0|max:99',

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
            'warehouse_liquidation_id.required'  => 'Vui lòng chọn 1 kho thanh lý'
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
            $contract = new LiquidationContract();
            $contract->code = $request->code;
            $contract->count = $count;
            $contract->type = LiquidationContract::HOP_DONG_THANH_LY;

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
            $contract->sale_invoice = $request->sale_invoice ?? 0;
            $contract->sale_invoice_percent = $request->sale_invoice_percent ?? 0;
            $contract->sum_adjusted = 0;
            $contract->total_extra_cost = $request->total_extra_cost;
            $contract->vat_extra_cost_percent = $request->vat_extra_cost_percent ?? 0;
            $contract->vat_extra_cost = $request->vat_extra_cost ?? 0;
            $contract->commission_cost_percent = $request->commission_cost_percent ?? 0;
            $contract->commission_cost = $request->commission_cost ?? 0;
			$contract->total_cost_before_liquidation = $request->total_cost_before_liquidation;
			$contract->total_liquidation_sale = $request->total_liquidation_sale;
            $contract->total_cost = $request->total_cost;
            $contract->cost_after_sale = $request->cost_after_sale;
            $contract->cost_after_commission = $request->cost_after_commission;
            $contract->sum_cost_before_discount = $request->sum_cost_before_discount ?: 0;
            $contract->sum_cost_after_discount = $request->sum_cost_after_discount ?: 0;
            $contract->sum_cost = $request->sum_cost ?: 0;
            $contract->cost_before_vat = $request->cost_before_vat;
            $contract->vat_percent = $request->vat_percent;
            $contract->vat_cost = $request->vat_cost;
            $contract->payed_cost = $request->payed_cost ?? 0;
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
            $contract->warehouse_liquidation_id = $request->warehouse_liquidation_id;
            $contract->guarantee = $request->guarantee;

            $contract->save();

            $contract->quotations()->sync($this->sortQuotationsToSync($request->quotation_ids));

            // cập nhật status báo giá về thành đã lập hợp đồng
            Quotation::updateStatusQuotations($request->quotation_ids, Quotation::DA_LAP_HOP_DONG);

            $contract->syncProducts($request->products);

            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            $contract->syncCosts($costs);

            $contract_process_payments = [];
            foreach ($request->contract_process_payments as $index => $contract_process_payment) {
                $item = [
                    'index' => $index + 1,
                    'deadline' => $contract_process_payment['deadline'] ?? null,
                    'amount' => $contract_process_payment['amount'],
                    'percent' => $contract_process_payment['percent'],
                    'note' => $contract_process_payment['note'] ?? '',
                    'addition_content' => $contract_process_payment['addition_content'] ?? '',
                    'contract_id' => $contract->id,
                    'created_by' => Auth::user()->id
                ];
                array_push($contract_process_payments, $item);
            }
            ContractProcessPayment::insert($contract_process_payments);
            $message = '';

            if ($status == 2) {
                $notification = new Notification();
//                $notification->url = route("liquidationContractShow", $contract->id, false);
                $notification->url = route("liquidationContract.approve", $contract->id, false);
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

    public function validateQuotations($quotation_ids)
    {
        $quotations = Quotation::whereIn('id', $quotation_ids)->get();
        if (!count($quotations)) {
            return false;
        }
        $quotation = $quotations[0];
        if ($quotation->status != 1 || $quotation->has_tmp_product) {
            return false;
        }
        for ($i = 1; $i < count($quotations); $i++) {
            if ($quotations[$i]->status != 1 || $quotations[$i]->has_tmp_product) {
                return false;
            }
            if ($quotations[$i]->created_by != Auth::user()->id) {
                return false;
            }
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

    public function sortQuotationsToSync($quotations)
    {
        $result = [];
        foreach ($quotations as $index => $quotation) {
            $result[$quotation] = ['index' => $index];
        }
        return $result;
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

            'contract_promotions.*.unit_id' => 'required|exists:units,id',
            'contract_promotions.*.product_id' => 'required|exists:products,id',
            'contract_promotions.*.quantity' => 'required|numeric|min:0|max:999999999999|not_in:0',

            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|numeric|min:0|max:999999999999|not_in:0',
            'products.*.price' => 'required|numeric|min:0|max:999999999999|not_in:0',
            'products.*.total_amount' => 'required|numeric|min:0|max:999999999999',
            'products.*.extra_cost' => 'nullable|numeric|min:0|max:999999999999',
			'delivery_cost_discount_percent' => 'required|min:0|max:99',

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
            'warehouse_liquidation_id.required' => 'Bắt buộc phải chọn',
        ];

        $validate = Validator::make(
            $request->all(),
            $rule,
            $translate
        );

        $json = new stdClass();
        $contract = LiquidationContract::findOrFail($id);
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
            $contract->sale_invoice = $request->sale_invoice ?? 0;
            $contract->sale_invoice_percent = $request->sale_invoice_percent ?? 0;
            $contract->total_extra_cost = $request->total_extra_cost;
            $contract->vat_extra_cost_percent = $request->vat_extra_cost_percent ?? 0;
            $contract->vat_extra_cost = $request->vat_extra_cost ?? 0;
            $contract->commission_cost_percent = $request->commission_cost_percent ?? 0;
            $contract->commission_cost = $request->commission_cost ?? 0;
			$contract->total_cost_before_liquidation = $request->total_cost_before_liquidation;
			$contract->total_liquidation_sale = $request->total_liquidation_sale;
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
            $contract->warehouse_liquidation_id = $request->warehouse_liquidation_id;
            $contract->guarantee = $request->guarantee;

            $contract->save();

            $contract->quotations()->sync($this->sortQuotationsToSync($request->quotation_ids));

            $contract->syncProducts($request->products);

            $costs = array_merge($request->get('costs', []), $request->get('revenue_costs', []));
            $contract->syncCosts($costs);

            $contract_process_payments = [];
            ContractProcessPayment::where('contract_id', $contract->id)->delete();
            foreach ($request->contract_process_payments as $index => $contract_process_payment) {
                $item = [
                    'id' => isset($contract_process_payment['id']) ? $contract_process_payment['id'] : null,
                    'index' => $index + 1,
                    'deadline' => isset($contract_process_payment['deadline']) ? $contract_process_payment['deadline'] : null,
                    'amount' => $contract_process_payment['amount'],
                    'percent' => $contract_process_payment['percent'],
                    'note' => isset($contract_process_payment['note']) ? $contract_process_payment['note'] : '',
                    'addition_content' => isset($contract_process_payment['addition_content']) ? $contract_process_payment['addition_content'] : '',
                    'contract_id' => $contract->id,
                    'created_by' => Auth::user()->id,
                    'updated_by' => Auth::user()->id
                ];
                array_push($contract_process_payments, $item);
            }
            ContractProcessPayment::insert($contract_process_payments);
            $message = '';

            if ($status == 2) {
                $notification = new Notification();
                $notification->url = route("liquidationContract.approve", $contract->id, false);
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

    // Xóa hợp đồng

    public function show($id)
    {
        $contract = LiquidationContract::findOrFail($id);
        if (!$contract->canView()) {
            return view('not_found');
        }
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getLiquidationContractTemplates())->select([
            'id',
            'template',
            'name'
        ])->get();
        $data = LiquidationContract::getDataForShow($id);

        $contract->getLogApproves($contract->id, LiquidationContract::class);
        $data['log_approves'] = $contract->log_approves;

        return view($this->view . '.show', compact(['data', 'contract', 'templates']));
    }

    public function edit($id)
    {
        $contract = LiquidationContract::findOrFail($id);
        if (!$contract->canEdit()) {
            return view('not_found');
        }
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getLiquidationContractTemplates())->select([
            'id',
            'template',
            'name'
        ])->get();
        $accounts = CompanyAccount::where(['company_id' => Auth::user()->info->company->id, 'status' => 1])->with(['currency'])->get();
        $provinces = Province::where('status', 1)->get();
        $brands = Brand::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $manufactures = Manufacture::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $origins = Origin::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $groups = Group::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $models = ProductModel::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
        $data = LiquidationContract::getDataForEdit($contract->id);
        $quotations = Quotation::where('created_by', Auth::user()->id)->where('status', 1)->orderBy('created_at',
            'desc')->paginate(10);
        return view($this->view . '.edit', compact([
            'templates',
            'accounts',
            'data',
            'contract',
            'provinces',
            'brands',
            'manufactures',
            'origins',
            'groups',
            'quotations',
            'models'
        ]));
    }

    public function delete($id)
    {
        $contract = LiquidationContract::findOrFail($id);

        $quotations = $contract->quotations;

        // cập nhật status báo giá về đã duyệt hoặc hết hiệu lực
        foreach ($quotations as $quotation) {
            $expire = Carbon::parse($quotation->created_at)->addDays($quotation->date_of_entering)->format('Y-m-d');
            if ($expire < date('Y-m-d')) {
                $quotation->status = Quotation::HET_HIEU_LUC;
            } else {
                $quotation->status = Quotation::DA_DUYET;
            }

            $quotation->save();
        }


        if (!$contract->canEdit()) {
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
        $contract = LiquidationContract::findOrFail($id);
        $json = new stdClass();
        if (!$contract->canApprove()) {
            $json->success = false;
            $json->message = "Không có quyền duyệt hợp đồng này!";
            return Response::json($json);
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

        /**
         * check số lượng của sản phẩm trong kho thanh lý trước
         */
        $products = $contract->products;
        $errors = [];
        foreach ($products as $product) {
            $stock = Product::getStockDetail($product->product_id, $contract->warehouse_liquidation_id, $product->unit_id, Auth::id());
            if (!$stock || $stock->in_stock < $product->quantity) {
                $errors[] = [
                    'product_name' => $product->product_name,
                    'in_stock' => $stock ? $stock->in_stock : 0,
                    'quantity' => $product->quantity
                ];
            }
        }
        if (count($errors)) {
            $json->success = false;
            $json->errors = $errors;
            $json->quantity_in_stockt_invalid = true;
            $json->message = "Số lượng sản phẩm trong kho không đủ, vui lòng kiểm tra lại.";
            return Response::json($json);
        }

        // kiểm tra hợp đồng có Doanh số vượt trội và vượt quá hạn mức
        if ($request->status == 1 && ContractService::overMaxExtraPricePercent($contract)) {
            return $this->responseErrors("Hợp đồng vượt quá hạn mức Doanh số vượt trội. Vui lòng chuyển duyệt BGD");
        }

        $now = date('Y-m-d H:i:s');
        $contract->status = $request->status;
        if ($request->status == 1) {
            $contract->approved_date = $now;
        }
        $contract->approve_comment = $request->comment;
        $contract->approver_changed = 1;
        $contract->save();

        // lưu log duyệt hợp đồng
        ContractApproveHistoryService::saveLogApprove($contract->id, LiquidationContract::class, $request->comment, ContractApproveHistory::DUYET);

        // logic lưu thông tin hạch toán
        $contract_ = clone $contract;
        SupportAccountingService::calculate($contract_, LiquidationContract::class, $request, true);
        $contract->prepickAll();

        $notification = new Notification();
        if ($request->status == 1) {
            $message = 'Duyệt hợp đồng thành công!';
            $notification->url = route("liquidationContractShow", $contract->id, false);
            $notification->content = Auth::user()->fullname . " đã duyệt hợp đồng của bạn.";
        } else {
            $message = "Bạn vừa không duyệt đơn hàng/hợp đồng ". $contract->code;
            $notification->url = route("liquidationContractEdit", $contract->id, false);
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

//    public function accept($id, Request $request)
//    {
//        $contract = LiquidationContract::findOrFail($id);
//        $json = new stdClass();
//        if (!$contract->canApprove()) {
//            $json->success = false;
//            $json->message = "Không có quyền duyệt hợp đồng này!";
//            return Response::json($json);
//        }
//
//        $validate = Validator::make(
//            $request->all(),
//            [
//                'comment' => [
//                    Rule::requiredIf($request->status == 3),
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
//
//        // kiểm tra hợp đồng có Doanh số vượt trội và vượt quá hạn mức
//        if ($request->status == 1 && ContractService::overMaxExtraPricePercent($contract)) {
//            return $this->responseErrors("Hợp đồng vượt quá hạn mức Doanh số vượt trội. Vui lòng chuyển duyệt BGD");
//        }
//
//        $now = date('Y-m-d H:i:s');
//        $contract->status = $request->status;
//        if ($request->status == 1) {
//            $contract->approved_date = $now;
//        }
//        $contract->approve_comment = $request->comment;
//        $contract->approver_changed = 1;
//        $contract->save();
//
//        // lưu log duyệt hợp đồng
//        ContractApproveHistoryService::saveLogApprove($contract->id, LiquidationContract::class, $request->comment, ContractApproveHistory::DUYET);
//
//        $notification = new Notification();
//        if ($request->status == 1) {
//            $notification->url = route("liquidationContractShow", $contract->id, false);
//            $notification->content = Auth::user()->fullname . " đã duyệt hợp đồng của bạn.";
//        } else {
//            $notification->url = route("liquidationContractEdit", $contract->id, false);
//            $notification->content = Auth::user()->fullname . " không duyệt hợp đồng của bạn.";
//        }
//        $notification->status = 0;
//        $notification->receiver_id = $contract->created_by;
//        $notification->created_by = Auth::user()->id;
//
//        $notification->save();
//
//        Redis::publish("user_notification_" . $contract->created_by, messageFromNotification($notification));
//
//        $json->success = true;
//        $json->message = "Duyệt hợp đồng thành công!";
//        return Response::json($json);
//    }

    public function preview($id)
    {
        $contract = LiquidationContract::where('id', $id)->firstOrFail();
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

    public function exportDocx($id)
    {
        $contract = LiquidationContract::where('id', $id)->firstOrFail();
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
        $contract = LiquidationContract::findOrFail($id);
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

        $contract->approver_id = $request->approver_id;
        $contract->valid_approver_id = $request->approver_id;
        $contract->approver_role_id = $request->role_id;
        $contract->approver_role = $approver_role->display_name;
        $contract->approver_changed = 1;
        $contract->change_approver_note = $request->note;

        $contract->save();

        // lưu log chuyển duyệt hợp đồng
        ContractApproveHistoryService::saveLogApprove($contract->id, LiquidationContract::class, $request->note, ContractApproveHistory::CHUYEN_DUYET, $request->approver_id);

        $notification = new Notification();
        $notification->url = route("liquidationContractShow", $contract->id, false);
        $notification->content = "Hợp đồng số <b>" . $contract->code . "</b> đã được đổi người duyệt";
        $notification->status = 0;
        $notification->receiver_id = $contract->created_by;
        $notification->created_by = Auth::user()->id;

        $notification->save();

        Redis::publish("user_notification_" . $contract->created_by, messageFromNotification($notification));

        $approver_notification = new Notification();
        $approver_notification->url = route("liquidationContractShow", $contract->id, false);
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

    // Xuất docx phụ lục

    public function exportExcelList()
    {
        $contracts = LiquidationContract::select([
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

    // Xuất excel phụ lục hàng hóa

    public function exportPDFList()
    {
        $data = LiquidationContract::select([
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
        $pdf = FastPDF::loadview($this->view . '.exports.list', compact('data'))->setPaper('a4');
        return $pdf->download('Danh_sach_hop_dong.pdf');
    }

    // Xuất excel phụ lục

    public function exportExtraContentDocx($id)
    {
        $contract = LiquidationContract::where('id', $id)->firstOrFail();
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

    // Xuất excel phụ lục khuyến mãi

    public function exportExtraProductExcel($id)
    {
        $contract = LiquidationContract::where('id', $id)->firstOrFail();
        // if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
        return (new ContractExtraContentProduct)
            ->forData($contract->excel_extra_content_product)
            ->download('Phu_luc_hang_hoa.xlsx');
    }

    public function exportExtraContentExcel(Request $request, $id)
    {
        $contract = LiquidationContract::where('id', $id)->firstOrFail();
        $index = empty($request->index) ? 0 : $request->index;
        // if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
        return (new ContractExtraContent)
            ->forData($contract->getExcelExtraContent($index))
            ->download('Phu_luc_thong_so_ky_thuat.xlsx');
    }

    public function exportExtraPromotionExcel($id)
    {
        $contract = LiquidationContract::where('id', $id)->firstOrFail();
        // if (!Auth::user()->canViewQuotation($quotation)) return view('not_found');
        return (new ContractExtraContentPromotion)
            ->forData($contract->excel_extra_content_promotion)
            ->download('Phu_luc_hang_khuyen_mai.xlsx');
    }

    public function printExtraContent(Request $request, $id)
    {
        $contract = LiquidationContract::where('id', $id)->firstOrFail();
        if (!$contract->canView()) {
            return view('not_found');
        }
        $template = ReportTemplate::where('id', ReportTemplate::HOP_DONG_HH_TB_VT_THUC_DAY_PL)->firstOrFail();
        $template = fillReport($template->template, $contract->getExtraContent(0, 0));
        $template = clearNull($template);
        return view('print_landscape', compact('template'));
    }

    public function printExtraContentPromotion($id)
    {
        $contract = LiquidationContract::where('id', $id)->firstOrFail();
        if (!$contract->canView()) {
            return view('not_found');
        }
        $template = ReportTemplate::where('id', ReportTemplate::PHU_LUC_KM)->firstOrFail();
        $template = fillReport($template->template, $contract->extra_content_promotion);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function printExtraContentProduct($id)
    {
        $contract = LiquidationContract::where('id', $id)->firstOrFail();
        if (!$contract->canView()) {
            return view('not_found');
        }
        $template = ReportTemplate::where('id', ReportTemplate::PHU_LUC_HH)->firstOrFail();
        $template = fillReport($template->template, $contract->extra_content_product);
        $template = clearNull($template);
        return view('print', compact('template'));
    }

    public function requestApprove(Request $request, $id)
    {
        $contract = LiquidationContract::findOrFail($id);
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
        $notification->url = route("liquidationContractShow", $contract->id, false);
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
        $contract = LiquidationContract::findOrFail($id);
        if (!$contract->canManagePayment()) {
            return view('not_found');
        }
        $data = LiquidationContract::getDataForPaymentManage($id);

        $templates = [];
        return view($this->view . '.payment_manage', compact(['data', 'templates', 'contract']));
    }

    public function deliveryManage(Request $request, $id)
    {
        $contract = LiquidationContract::findOrFail($id);
        if (!$contract->canManagePayment()) {
            return view('not_found');
        }
        $data = LiquidationContract::getDataForDeliveryManage($id);
        return view($this->view . '.delivery_manage', compact(['data', 'contract']));
    }

    public function updateDocuments(Request $request, $id)
    {
        $json = new stdClass();
        $contract = LiquidationContract::findOrFail($id);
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
            $results[] = $contract->attachments;
            $contract->valid_approve_document = join(', ', $results);
        }


        $contract->save();

        // $notification = new Notification();
        // $notification->url = route("liquidationContract.validApprove", $contract->id, false);
        // $notification->content = "Bạn có một hợp đồng cần duyệt hiệu lực từ ".Auth::user()->fullname;
        // $notification->status = 0;
        // $notification->receiver_id = $contract->valid_approver_id;
        // $notification->created_by = Auth::user()->id;

        // $notification->save();

        // Redis::publish("user_notification_".$contract->valid_approver_id, messageFromNotification($notification));

        $json->success = true;
        $json->message = "Cập nhật thành công!";
        $json->data = $contract->valid_approve_document;
        return Response::json($json);
    }

    public function validApprove(Request $request, $id)
    {
        $contract = LiquidationContract::findOrFail($id);
        if (!$contract->canValidApproveForm()) {
            return view('not_found');
        }
        $data = SupportAccountingService::getAccountingInfo($contract, LiquidationContract::class);
        return view($this->view . '.valid_approve', compact('data'));
    }

    public function validApproveAccept(SupportAccountingRequest $request, $id)
    {
        $json = new stdClass();
        $contract = LiquidationContract::findOrFail($id);
        if (!$contract->canValidApproveForm() || !$contract->canValidApprove()) {
            $json->success = false;
            $json->message = "Bạn không đủ quyền!";
            return Response::json($json);
        }

        /**
         * check số lượng của sản phẩm trong kho thanh lý trước
         */
        $products = $contract->products;
        $errors = [];
        foreach ($products as $product) {
            $stock = Product::getStockDetail($product->product_id, $contract->warehouse_liquidation_id, $product->unit_id, Auth::id());
            if (!$stock || $stock->in_stock < $product->quantity) {
                $errors[] = [
                    'product_name' => $product->product_name,
                    'in_stock' => $stock ? $stock->in_stock : 0,
                    'quantity' => $product->quantity
                ];
            }
        }
        if (count($errors)) {
            $json->success = false;
            $json->errors = $errors;
            $json->quantity_in_stockt_invalid = true;
            $json->message = "Số lượng sản phẩm trong kho không đủ, vui lòng kiểm tra lại.";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $contract_ = clone $contract;
            SupportAccountingService::calculate($contract_, LiquidationContract::class, $request, true);

            $contract->valid_comment = $request->valid_comment;
            $contract->status = 6;
            $contract->save();

            $contract->prepickAll();

            // lưu log duyệt hiệu lực
            ContractApproveHistoryService::saveLogApprove($contract->id, LiquidationContract::class, $request->valid_comment, ContractApproveHistory::DUYET_HIEU_LUC);

            /**
             * create notify
             */
            $notification = new Notification();
            $notification->url = route("liquidationContract.paymentManage", $contract->id, false);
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

//    public function validApproveReject(Request $request, $id)
//    {
//        $json = new stdClass();
//        $contract = LiquidationContract::findOrFail($id);
//        if (!$contract->canValidApproveForm()) {
//            $json->success = false;
//            $json->message = "Bạn không đủ quyền!";
//            return Response::json($json);
//        }
//        $rule = [
//            'valid_comment' => 'required'
//        ];
//
//        $translate =
//            [
//                'valid_comment.required' => 'Bắt buộc phải nhập',
//                'valid_comment.max' => 'Không được nhập quá 255 ký tự',
//            ];
//
//        $validate = Validator::make(
//            $request->all(),
//            $rule,
//            $translate
//        );
//
//        $json = new stdClass();
//
//        if ($validate->fails()) {
//            $json->success = false;
//            $json->errors = $validate->errors();
//            $json->message = "Thao tác thất bại!";
//            return Response::json($json);
//        }
//
//        DB::beginTransaction();
//        try {
//            $contract->valid_comment = $request->valid_comment;
//            $contract->status = 1;
//            if (file_exists(public_path() . $contract->valid_approve_document)) {
//                unlink(public_path() . $contract->valid_approve_document);
//            }
//            $contract->valid_approve_document = '';
//            $contract->save();
//
//            $json->success = true;
//            $notification = new Notification();
//            $notification->url = route("liquidationContractShow", $contract->id, false);
//            $notification->content = Auth::user()->fullname . " không duyệt hiệu lực hợp đồng số <b>" . $contract->code . "</b>";
//            $notification->status = 0;
//            $notification->receiver_id = $contract->created_by;
//            $notification->created_by = Auth::user()->id;
//
//            $notification->save();
//
//            Redis::publish("user_notification_" . $contract->created_by, messageFromNotification($notification));
//
//            $json->message = "Thao tác thành công";
//            DB::commit();
//            return Response::json($json);
//        } catch (Exception $e) {
//            DB::rollBack();
//            throw new Exception($e->getMessage());
//        }
//    }

    public function validApproveReject(Request $request, $id)
    {
        $json = new stdClass();
        $contract = LiquidationContract::findOrFail($id);
//        if (!$contract->canValidApproveForm()) {
//            $json->success = false;
//            $json->message = "Bạn không đủ quyền!";
//            return Response::json($json);
//        }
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
//            if (file_exists(public_path() . $contract->valid_approve_document)) {
//                unlink(public_path() . $contract->valid_approve_document);
//            }
            $contract->valid_approve_document = '';
            $contract->save();

            $json->success = true;
            $notification = new Notification();
            $notification->url = route("liquidationContractShow", $contract->id, false);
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
        $contract = LiquidationContract::findOrFail($id);
        $json = new stdClass();
        if (!$contract->canValidApproveForm()) {
            $json->success = false;
            $json->message = "Không có quyền chuyển duyệt hợp đồng này!";
            return Response::json($json);
        }

        DB::beginTransaction();
        try {
            $contract_ = clone $contract;
            SupportAccountingService::calculate($contract_, LiquidationContract::class, $request);

            $contract->valid_approver_id = $request->approver_id;
            $contract->change_valid_approver_note = $request->note;
            $contract->approver_changed = 1;
            $contract->save();

            // lưu log chuyển duyệt hiệu lực
            ContractApproveHistoryService::saveLogApprove($contract->id, LiquidationContract::class, $request->note, ContractApproveHistory::CHUYEN_DUYET_HIEU_LUC, $request->approver_id);

            $approver_notification = new Notification();
            $approver_notification->url = route("liquidationContract.validApprove", $contract->id, false);
            $approver_notification->content = "Bạn có một hợp đồng cần duyệt hiệu lực từ " . $contract->employee_create->fullname;
            $approver_notification->status = 0;
            $approver_notification->receiver_id = $contract->valid_approver_id;
            $approver_notification->created_by = Auth::user()->id;

            $approver_notification->save();

            Redis::publish("user_notification_" . $contract->valid_approver_id,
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

    /**
     * @param SupportAccountingChangeApproverRequest $request
     * @param $id
     * @return \Illuminate\Http\JsonResponse
     * @throws Exception
     * màn chuyển duyệt trong màn approve
     */
    public function changeValidApprover2(SupportAccountingChangeApproverRequest $request, $id)
    {
        $contract = LiquidationContract::findOrFail($id);
        $json = new stdClass();
//        if (!$contract->canValidApproveForm()) {
//            $json->success = false;
//            $json->message = "Không có quyền chuyển duyệt hợp đồng này!";
//            return Response::json($json);
//        }

        DB::beginTransaction();
        try {
            $contract_ = clone $contract;
            SupportAccountingService::calculate($contract_, LiquidationContract::class, $request);

            $contract->approver_id = $request->approver_id;
            $contract->change_approver_note = $request->note;
            $contract->approver_changed = 1;
            $contract->save();

            // lưu log chuyển duyệt hiệu lực
            ContractApproveHistoryService::saveLogApprove($contract->id, LiquidationContract::class, $request->note, ContractApproveHistory::CHUYEN_DUYET_HIEU_LUC, $request->approver_id);

            $approver_notification = new Notification();
            $approver_notification->url = route("liquidationContract.approve", $contract->id, false);
            $approver_notification->content = "Bạn có một hợp đồng cần duyệt từ " . $contract->employee_create->fullname;
            $approver_notification->status = 0;
            $approver_notification->receiver_id = $contract->approver_id;
            $approver_notification->created_by = Auth::user()->id;

            $approver_notification->save();

            Redis::publish("user_notification_" . $contract->approver_id,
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

    public function printAccounting($id)
    {
        $accounting = ContractAccounting::where('contract_id', $id)->firstOrFail();
        $template = $accounting->print_template;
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
        $contract = LiquidationContract::where('id', $id)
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

    public function getDataForDeliveryManage(Request $request, $id)
    {
        $contract = LiquidationContract::findOrFail($id);
        $json = new stdClass();
        if (!$contract->canManageDelivery()) {
            $json->success = false;
            $json->message = "Không thể chọn hợp đồng này";
        }
        $json->success = true;
        $json->data = LiquidationContract::getDataForDeliveryManage($id);
        return Response::json($json);
    }

    public function printAcceptanceDeliveryReport(Request $request, $id) {
        $object = LiquidationContract::where('id', $id)->firstOrFail();
        if (!$object->canView()) return view('not_found');
        $template = $object->getAcceptanceDeliveryTemplate($request);
        return view('print', compact('template'));
    }

    /**
     * @param $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\View\View
     * màn duyệt mới
     */
    public function approve($id)
    {
        $contract = LiquidationContract::findOrFail($id);
        if (!$contract->canView()) {
            return view('not_found');
        }
        $templates = ReportTemplate::whereIn('id', ReportTemplate::getLiquidationContractTemplates())->select([
            'id',
            'template',
            'name'
        ])->get();
        $data = LiquidationContract::getDataForShow($id);

        $contract->getLogApproves($contract->id, LiquidationContract::class);
        $data['log_approves'] = $contract->log_approves;

        $support_accounting = SupportAccountingService::getAccountingInfo($contract, LiquidationContract::class);

        $no_comment = true;

        return view($this->view . '.approve', compact(['data', 'contract', 'templates', 'support_accounting', 'no_comment']));
    }

    public function printExpectAccounting(Request $request, $id)
    {
        $contract = LiquidationContract::findOrFail($id);

        DB::beginTransaction();
        try {
            $supportAccounting = new SupportAccounting();

            $template = $supportAccounting->printExpectAccounting($contract, LiquidationContract::class, $request);

            return view('print', compact('template'));
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

}

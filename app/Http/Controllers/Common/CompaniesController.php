<?php

namespace App\Http\Controllers\Common;

use App\Http\Traits\ResponseTrait;
use App\Model\Accounting\Bank;
use App\Model\Accounting\BankBranch;
use App\Model\Common\CompanyIntervalCustomerCare;
use App\Model\Common\CompanyRegulationHistory;
use Illuminate\Http\Request;
use App\Model\Common\Company;
use App\Model\Warehouse\Warehouse;
use Illuminate\Validation\Rule;
use Validator;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use \stdClass;
use Response;
use Auth;
use App\Http\Controllers\Controller;
use App\Http\Requests\CompanyRegulationRequest;
use App\Model\Common\CompanyPriceTypes as CommonCompanyPriceTypes;
use App\Model\Common\CompanyProductTypes as CommonCompanyProductTypes;
use App\Model\Common\District;
use App\Model\Common\Hamlet;
use App\Model\Common\Nation;
use App\Model\Common\Province;
use App\Model\Common\Ward;
use App\Model\Order\CompanyPriceTypes;
use App\Model\Order\CompanyProductTypes;
use App\Model\Warehouse\AccountingWarehouse;
use Exception;
use Illuminate\Support\Arr;
use App\Helpers\CmcS3Helper;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class CompaniesController extends Controller
{

    use ResponseTrait;

    public function index()
    {
        return view('common.companies.list');
    }

    // Hàm phân trang, search cho datatable
    public function searchData(Request $request)
    {
        $companies = Company::with(['employee_create', 'employee_update']);

        if (empty($request->get('order'))) {
            $companies = $companies->orderBy('created_at', 'DESC');
        }

        return Datatables::of($companies)
            ->editColumn('updated_at', function ($company) {
                return \Carbon\Carbon::parse($company->updated_at)->format("d/m/Y");
            })
            ->editColumn('updated_by', function ($company) {
                return $company->employee->fullname ?? "";
            })
            ->editColumn('status', function ($company) {
                if ($company->status == 1) {
                    return '<span class="bg-success status-span">Hoạt động</span>';
                } else if ($company->status == 0) {
                    return '<span class="bg-danger status-span">Khóa</span>';
                }
            })
            ->editColumn('config_settlement_period', function ($company) {
                $config_settlement_period = $company->config_settlement_period ? json_decode($company->config_settlement_period, true) : [];
                $count = count($config_settlement_period);
                return '<a class="bg-primary status-span" href="'.route('company.configSettlementPeriod', $company->id).'">Cấu hình kỳ quyết toán quý '.'('.$count.')'.'</a>&nbsp;&nbsp;<a class="bg-primary status-span" href="'.route('company.getRegulations', $company->id).'">Quy chế công ty</a>';
            })
            ->addColumn('action', function ($company) {
                return '<a href="'. route('company.edit', $company->id) .'"title="Sửa công ty" class="btn btn-mini btn-primary"><i class="fa fa-pencil"></i></a> ' .
                    '<a href="'. route('company.historyChangeRegulation', $company->id) .'"title="Lịch sử thay đổi quy chế" class="btn btn-mini btn-primary"><i class="fa fa-history"></i></a> ' .
                    '<a href="'. route('company.delete', $company->id) .'"title="Xóa công ty" class="btn btn-mini btn-danger delete"><i class="fa fa-remove"></i></a>';
            })
            ->addIndexColumn()
            ->rawColumns(['status', 'action', 'config_settlement_period'])
            ->make(true);
    }

    // // Xuất Excel
    // public function exportExcel() {
    //     return (new FastExcel(Brand::all()))->download('companies.xlsx', function ($company) {
    //         return [
    //             'ID' => $company->id,
    //             'Tên nhóm' => $company->name,
    //             'Vị trí' => $company->position,
    //             'Trạng thái' => $company->status == 0 ? 'Khóa' : 'Hoạt động',
    //             'Ngày tạo'=> \Carbon\Carbon::parse($company->created_at)->format("d/m/Y"),
    //             'Người tạo'=> $company->created_by ? $company->employee->fullname : 'Admin'
    //         ];
    //     });
    // }

    // // Xuất CSV
    // public function exportCSV() {
    //     return (new FastExcel(Brand::all()))->download('companies.csv', function ($company) {
    //         return [
    //             'ID' => $company->id,
    //             'Tên nhóm' => $company->name,
    //             'Vị trí' => $company->position,
    //             'Trạng thái' => $company->status == 0 ? 'Khóa' : 'Hoạt động',
    //             'Ngày tạo'=> \Carbon\Carbon::parse($company->created_at)->format("d/m/Y"),
    //             'Người tạo'=> $company->created_by ? $company->employee->fullname : 'Admin'
    //         ];
    //     });
    // }

    // // Xuất PDF
    // public function exportPDF() {
    //     $companies = Brand::all();
    //     $pdf = PDF::loadView('catalogs.companies.pdf', compact('companies'));
    //     return $pdf->download('companies.pdf');
    // }

    public function create()
    {
        $companies = Company::where('status', 1)->where('parent_id', null)->select(['id', 'name'])->get();
        $banks = Bank::query()->get();
        $bankBranches = BankBranch::query()->get();

        return view('common.companies.create', compact(['companies', 'banks', 'bankBranches']));
    }

    public function store(Request $request)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => 'required|unique:companies|max:255',
				'code' => 'required|unique:companies|max:255',
                'address' => 'max:255',
                'english_name' => 'nullable|unique:companies|max:255',
                'english_address' => 'nullable|max:255',
                'phone' => 'required|regex:/^(0)[0-9]{9,11}$/',
                'fax' => 'nullable|max:20',
                'tax_code' => 'required|regex:/^[0-9\-]{1,14}$/',
                'email' => 'required|email|max:255',
                'website' => 'nullable|max:255',
                'deputy_name' => 'required|max:255',
                'deputy_role' => 'required|exists:roles,id',
                'job_descriptions' => 'required',
                'logo' => 'required',
                'header' => 'required',
                'status' => 'required',
                'parent_id' => 'nullable|exists:companies,id',
                'promo_warehouse_ids' => 'required|array',
                'promo_warehouse_ids.*' => 'exists:accounting_warehouses,id',
                'work_price' => 'required|numeric|min:1|max:999999999',
                'coefficient_price_service' => 'nullable|numeric|min:0|max:100',
                'minimum_stipulation_effect_contract' => 'nullable|numeric|min:0|max:100',
                'maximum_market_cost_percent' => 'nullable|numeric|min:0|max:100',
                'pre_deposit_fund_before_export' =>  'nullable|numeric|min:0|max:100',
                'coefficient_price_delivery' => 'nullable|numeric|min:0',
                'province_id' => 'required|exists:provinces,id',
                'district_id' => 'required|exists:districts,id',
                'ward_id' => 'required|exists:wards,id',
                'hamlet_id' => 'required|exists:hamlets,id',
                'apartment_number' => 'nullable',
                'department_main_commissions_percent' => 'required|numeric|min:1|max:100',
                'old_customer_discount_percent' => 'numeric|min:0|max:100',
                'old_customer_discount_supplies_percent' => 'numeric|min:0|max:100',
                'departments_support_commissions_percent' => 'required|numeric|min:1|max:100',
                'deposit_percent' => 'required|numeric|min:1|max:100',
                'company_pay_km' => 'required|numeric|min:0|max:999999',
                'pay_value_order' => 'required|numeric|min:0',
                'contract_performance_bonus_percent' => 'required|numeric|min:0|max:100',
                'attachment_passport' => 'nullable|file|mimes:pdf|max:10240',

            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'name.max' => 'Nhập tối đa 255 ký tự',
                'address.max' => 'Nhập tối đa 255 ký tự',
                'english_name.unique' => 'Đã tồn tại trên hệ thống',
                'english_name.max' => 'Nhập tối đa 255 ký tự',
                'english_address.max' => 'Nhập tối đa 255 ký tự',
                'phone.required' => 'Bắt buộc phải nhập',
                'phone.regex' => 'Không hợp lệ',
                'fax.max' => 'Nhập tối đa 20 ký tự',
                'tax_code.required' => 'Bắt buộc phải nhập',
                'tax_code.regex' => 'Không hợp lệ',
                'email.required' => 'Bắt buộc phải nhập',
                'email.max' => 'Nhập tối đa 255 ký tự',
                'email.email' => 'Không hợp lệ',
                'website.max' => 'Nhập tối đa 255 ký tự',
                'deputy_name.required' => 'Bắt buộc phải nhập',
                'deputy_name.max' => 'Nhập tối đa 255 ký tự',
                'deputy_role.required' => 'Bắt buộc phải nhập',
                'deputy_role.exists' => 'Không tồn tại trên hệ thống',
                'job_descriptions.required' => 'Bắt buộc phải nhập',
                'logo.required' => 'Bắt buộc phải nhập',
                'header.required' => 'Bắt buộc phải nhập',
                'status.required' => 'Bắt buộc phải chọn',
                'promo_warehouse_id.required' => 'Bắt buộc phải chọn',
                'work_price.min' => 'Bắt buộc phải nhập',
                'coefficient_price_service.min' => 'Giá trị không được nhỏ hơn 0',
                'coefficient_price_service.max' => 'Giá trị không được lớn hơn 100',
                'coefficient_price_delivery.min' => 'Giá trị không được nhỏ hơn 0',
                'minimum_stipulation_effect_contract.min' => 'Giá trị không được nhỏ hơn 0',
                'minimum_stipulation_effect_contract.max' => 'Giá trị không được lớn hơn 100',
                'maximum_market_cost_percent.min' => 'Giá trị không được nhỏ hơn 0',
                'maximum_market_cost_percent.max' => 'Giá trị không được lớn hơn 100',
                'pre_deposit_fund_before_export.min' => 'Giá trị không được nhỏ hơn 0',
                'pre_deposit_fund_before_export.max' => 'Giá trị không được lớn hơn 100',

                'province_id.required' => 'Bắt buộc nhập',
                'province_id.exists' => 'Không tồn tại',
                'district_id.required' => 'Bắt buộc nhập',
                'district_id.exists' => 'Không tồn tại',
                'ward_id.required' => 'Bắt buộc nhập',
                'ward_id.exists' => 'Không tồn tại',
                'hamlet_id.required' => 'Bắt buộc nhập',
                'hamlet_id.exists' => 'Không tồn tại',

                'department_main_commissions_percent.required' => 'Bắt buộc phải nhập',
                'department_main_commissions_percent.min' => 'Giá trị không được nhỏ hơn 0',
                'department_main_commissions_percent.max' => 'Giá trị không được lớn hơn 100',

                'old_customer_discount_percent.min' => 'Giá trị không được nhỏ hơn 0',
                'old_customer_discount_percent.max' => 'Giá trị không được lớn hơn 100',

                'old_customer_discount_supplies_percent.min' => 'Giá trị không được nhỏ hơn 0',
                'old_customer_discount_supplies_percent.max' => 'Giá trị không được lớn hơn 100',

                'departments_support_commissions_percent.required' => 'Bắt buộc phải nhập',
                'departments_support_commissions_percent.min' => 'Giá trị không được nhỏ hơn 0',
                'departments_support_commissions_percent.max' => 'Giá trị không được lớn hơn 100',

                'attachment_passport.file' => 'File không hợp lệ',
                'attachment_passport.mimes' => 'File không hợp lệ',
                'attachment_passport.max' => 'File không được lớn hơn 10MB',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Tạo công ty thất bại!";
            return Response::json($json);
		}

        $company = new Company();
        $company->name = $request->name;
		$company->code = $request->code;
        $company->address = $request->address;
        $company->english_name = $request->english_name;
        $company->english_address = $request->english_address;
        $company->phone = $request->phone;
        $company->fax = $request->fax;
        $company->tax_code = $request->tax_code;
        $company->email = $request->email;
        $company->website = $request->website;
        $company->deputy_name = $request->deputy_name;
        $company->deputy_role = $request->deputy_role;
        $company->job_descriptions = $request->job_descriptions;
        $company->logo = $request->logo;
        $company->header = $request->header;
        $company->status = $request->status;
        $company->parent_id = $request->parent_id;

        $company->promo_warehouse_ids = $request->promo_warehouse_ids;
        $company->work_price = $request->work_price;
        $company->coefficient_price_service = $request->coefficient_price_service;
        $company->coefficient_price_service_outsource = $request->coefficient_price_service_outsource;
        $company->coefficient_price_delivery = $request->coefficient_price_delivery;
        $company->minimum_stipulation_effect_contract = $request->minimum_stipulation_effect_contract;
        $company->maximum_market_cost_percent = $request->maximum_market_cost_percent;
        $company->pre_deposit_fund_before_export = $request->pre_deposit_fund_before_export;

        $company->province_id = $request->province_id;
        $company->district_id = $request->district_id;
        $company->ward_id = $request->ward_id;
        $company->hamlet_id = $request->hamlet_id;
        $company->apartment_number = $request->apartment_number;
        $company->limit_export_debt_employee = $request->limit_export_debt_employee;
        $company->old_customer_discount_percent = $request->old_customer_discount_percent;
        $company->old_customer_discount_supplies_percent = $request->old_customer_discount_supplies_percent;
        $company->department_main_commissions_percent = $request->department_main_commissions_percent;
        $company->departments_support_commissions_percent = $request->departments_support_commissions_percent;
        $company->deposit_percent = $request->deposit_percent;

        $company->overdue_date_max_customer = $request->overdue_date_max_customer;
        $company->overdue_date_max_agency = $request->overdue_date_max_agency;
        $company->overdue_date_max_service = $request->overdue_date_max_service;
        $company->adjust_odd_balance = $request->adjust_odd_balance;
        $company->company_pay_km = $request->company_pay_km;
        $company->pay_value_order = $request->pay_value_order;
        $company->group_end_port = $request->group_end_port;
        $company->revenue_calculates_productivity_bonus = $request->revenue_calculates_productivity_bonus;
        $company->contract_performance_bonus_percent = $request->contract_performance_bonus_percent;
        $company->chapter_code = $request->chapter_code;
        $company->industry_code = $request->industry_code;

        if ($request->hasFile('attachment_passport')) {
            $fileName = $request->file('attachment_passport')->getClientOriginalName();
            $destinationPath = public_path('pdf');

            // Kiểm tra và tạo thư mục nếu chưa tồn tại
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            $filePath = $request->file('attachment_passport')->move($destinationPath, $fileName);
            $company->attachment_passport = '/pdf/' . $fileName;
        }

        $company->save();

        $json->success = true;
		$json->message = "Tạo công ty thành công!";
		return Response::json($json);
    }

    public function getRegulations($id)
    {
        $company = Company::query()->with(['intervalCustomerCare', 'ruleCommissions'])->where('id', $id)->firstOrFail();
        $companyPriceType = CommonCompanyPriceTypes::select('price_type_id as id', 'coefficient', 'name')->where('company_id', $company->id)->get()->toArray();
        $companyProductType = CommonCompanyProductTypes::select(DB::raw('product_type_id as value'), 'coefficient', 'name')->where('company_id', $company->id)->get()->toArray();
        $company->price_types = $companyPriceType;
        $company->product_types = $companyProductType;
        $company->rule_commissions = $company->ruleCommissions;
        $service = Company::GIA_DICH_VU;
        return view('common.companies.regulation', compact(['company', 'service']));
    }

    public function postRegulations(CompanyRegulationRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $data_include = [
                'work_price' => 'Đơn giá công',
                'work_bond' => 'Công khoán',
                'coefficient_price_service' => 'Hệ số tính giá bán dịch vụ',
                'coefficient_price_service_outsource' => 'Hệ số tính giá bán dịch vụ thuê ngoài',
                'per_discount_service' => 'Tỷ lệ % Chiết khấu dịch vụ',
                'per_discount_prod_service' => 'Tỷ lệ % chiết khấu hàng làm dịch vụ',
                'company_pay_km' => 'Số KM hỗ trợ vận chuyển',
                'pay_value_order' => 'Giá trị đơn hàng hỗ trợ vận chuyển',
                'department_main_commissions_percent' => 'Tỷ lệ chia phòng thực hiện',
                'departments_support_commissions_percent' => 'Tỷ lệ chia phòng hỗ trợ',
                'limit_export_debt_employee' => 'Hạn mức công nợ xuất hàng NV',
                'adjust_odd_balance' => 'Số dư lẻ tối đa cho phép điều chỉnh',
                'overdue_date_max_customer' => 'Số ngày quá hạn tối đa được tính lãi  (Bán lẻ)',
                'overdue_date_max_agency' => 'Số ngày quá hạn tối đa được tính lãi  (Đại lý)',
                'overdue_date_max_service' => 'Số ngày quá hạn tối đa được tính lãi  (Dịch vụ)',
                'minimum_stipulation_effect_contract' => '% Hiệu quả HĐ tối thiểu',
                'warning_due_date' => 'Thời gian hiển thị cảnh báo thu nợ đến hạn',
                'prepick_other_value' => 'Giá trị giữ hàng khác',
                'borrow_limit_value' => 'Giới hạn giá trị hàng mượn',
                'interest_rate' => 'Lãi suất',
                'overdue_date_export_direct' => 'Hạn xuất hàng nhập thẳng (Số ngày)',
                'number_product_custom_declaration' => "Số hàng tờ khai hải quan",
                'warning_product_delivery' => "Số ngày vượt quá thời gian cần giao"
            ];
            $input = array_keys($data_include);
            $input[] = 'prepick_contract_types';
            $company = Company::query()->findOrFail($id);
            $data = $request->only($input);
            $original = $company->getOriginal();
            $originalProductTypes = $company->productTypes->toArray();
            $originalPriceTypes = $company->priceTypes->toArray();
            $company->fill($data);
            $company->save();
            $company->syncProductTypes($request->product_types ?? []);
            $company->syncRuleCommissions($request->rule_commissions ?? []);
            $company->syncPriceTypes($request->price_types ?? []);
            $company->saveHistoryChangeRegulation($company->id, $original, $company->attributesToArray(), $originalProductTypes, $originalPriceTypes, $request->product_types, $request->price_types, $data_include);
            $company->syncIntervalCustomerCare($request->interval_customer_care);

            DB::commit();
            $json = new stdClass();
            $json->success = true;
            $json->message = "Tạo quy chế công ty thành công!";
            return Response::json($json);
        } catch (Exception $exception) {
            DB::rollBack();
            throw new Exception($exception->getMessage());
        }
    }

    public function edit($id)
    {
        $company = Company::query()->with(['intervalCustomerCare'])->where('id', $id)->firstOrFail();
        $companies = Company::where('status', 1)->where('parent_id', null)->where('id', '!=', $id)->select(['id', 'name'])->get();
        $nations = Nation::select(['id', 'name'])->get();
        $provinces = Province::where('nation_id', '=', 1)->select(['id', 'name'])->get();
        $districts = District::where('province_id', '=', $company->province_id)->select(['id', 'name'])->get();
        $wards = Ward::where('district_id', '=', $company->district_id)->select(['id', 'name'])->get();
        $hamlets = Hamlet::where('ward_id', '=', $company->ward_id)->select(['id', 'name'])->get();
        $banks = Bank::query()->get();
        $bankBranches = BankBranch::query()->get();
        $warehouses = AccountingWarehouse::getForCompaniesSelect($id);
        return view('common.companies.edit', compact(['company', 'companies', 'nations',
            'provinces', 'districts', 'wards', 'hamlets', 'banks', 'bankBranches', 'warehouses']));
    }

    public function update(Request $request, $id)
    {
        $validate = Validator::make(
            $request->all(),
            [
                'name' => 'required|max:255|unique:companies,name,'.$id,
				'code' => 'required|max:255|unique:companies,code,'.$id,
                'address' => 'max:255',
                'english_name' => 'nullable|max:255|unique:companies,english_name,'.$id,
                'english_address' => 'nullable|max:255',
                'phone' => 'required|regex:/^(0)[0-9]{9,11}$/',
                'fax' => 'nullable|max:20',
                'tax_code' => 'required|regex:/^[0-9\-]{1,14}$/',
                'email' => 'required|email|max:255',
                'website' => 'nullable|max:255',
                'deputy_name' => 'required|max:255',
                'deputy_role' => 'required|exists:roles,id',
                'job_descriptions' => 'required',
                'logo' => 'required',
                'header' => 'required',
                'status' => 'required',
                'parent_id' => 'nullable|exists:companies,id',
                'promo_warehouse_ids' => 'array|required',
                'promo_warehouse_ids.*' => 'exists:accounting_warehouses,id',
                'work_price' => 'required|numeric|min:1|max:999999999',
                'coefficient_price_service' => 'nullable|numeric|min:0|max:100',
                'minimum_stipulation_effect_contract' => 'nullable|numeric|min:0|max:100',
                'maximum_market_cost_percent' => 'nullable|numeric|min:0|max:100',
                'pre_deposit_fund_before_export' =>  'nullable|numeric|min:0|max:100',
                'coefficient_price_delivery' => 'nullable|numeric|min:0',
                'province_id' => 'required|exists:provinces,id',
                'district_id' => 'required|exists:districts,id',
                'ward_id' => 'required|exists:wards,id',
                'hamlet_id' => 'required|exists:hamlets,id',
                'apartment_number' => 'nullable',
                'department_main_commissions_percent' => 'required|numeric|min:1|max:100',
                'departments_support_commissions_percent' => 'required|numeric|min:1|max:100',
                'deposit_percent' => 'required|numeric|min:0|max:100',
                'company_pay_km' => 'required|numeric|min:0|max:999999',
                'pay_value_order' => 'required|numeric|min:0',
                'old_customer_discount_percent' => 'numeric|min:0|max:100',
                'old_customer_discount_supplies_percent' => 'numeric|min:0|max:100',
                'attachment_passport' => 'nullable|file|mimes:pdf|max:10240',
                'contract_performance_bonus_percent' => 'required|numeric|min:0|max:100',
            ],
            [
                'name.required' => 'Bắt buộc phải nhập',
                'name.unique' => 'Đã tồn tại trên hệ thống',
                'name.max' => 'Nhập tối đa 255 ký tự',
                'address.required' => 'Bắt buộc phải nhập',
                'address.max' => 'Nhập tối đa 255 ký tự',
                'english_name.unique' => 'Đã tồn tại trên hệ thống',
                'english_name.max' => 'Nhập tối đa 255 ký tự',
                'english_address.max' => 'Nhập tối đa 255 ký tự',
                'phone.required' => 'Bắt buộc phải nhập',
                'phone.regex' => 'Không hợp lệ',
                'fax.max' => 'Nhập tối đa 20 ký tự',
                'tax_code.required' => 'Bắt buộc phải nhập',
                'tax_code.regex' => 'Không hợp lệ',
                'email.required' => 'Bắt buộc phải nhập',
                'email.max' => 'Nhập tối đa 255 ký tự',
                'email.email' => 'Không hợp lệ',
                'website.max' => 'Nhập tối đa 255 ký tự',
                'deputy_name.required' => 'Bắt buộc phải nhập',
                'deputy_name.max' => 'Nhập tối đa 255 ký tự',
                'deputy_role.required' => 'Bắt buộc phải nhập',
                'deputy_role.exists' => 'Không tồn tại trên hệ thống',
                'job_descriptions.required' => 'Bắt buộc phải nhập',
                'logo.required' => 'Bắt buộc phải nhập',
                'header.required' => 'Bắt buộc phải nhập',
                'status.required' => 'Bắt buộc phải chọn',
                'work_price.min' => 'Bắt buộc phải nhập',
                'coefficient_price_service.min' => 'Giá trị không được nhỏ hơn 0',
                'coefficient_price_service.max' => 'Giá trị không được lớn hơn 100',
                'minimum_stipulation_effect_contract.min' => 'Giá trị không được nhỏ hơn 0',
                'minimum_stipulation_effect_contract.max' => 'Giá trị không được lớn hơn 100',
                'maximum_market_cost_percent.min' => 'Giá trị không được nhỏ hơn 0',
                'maximum_market_cost_percent.max' => 'Giá trị không được lớn hơn 100',
                'pre_deposit_fund_before_export.min' => 'Giá trị không được nhỏ hơn 0',
                'pre_deposit_fund_before_export.max' => 'Giá trị không được lớn hơn 100',

                'province_id.required' => 'Bắt buộc nhập',
                'province_id.exists' => 'Không tồn tại',
                'district_id.required' => 'Bắt buộc nhập',
                'district_id.exists' => 'Không tồn tại',
                'ward_id.required' => 'Bắt buộc nhập',
                'ward_id.exists' => 'Không tồn tại',
                'hamlet_id.required' => 'Bắt buộc nhập',
                'hamlet_id.exists' => 'Không tồn tại',

                'department_main_commissions_percent.required' => 'Bắt buộc phải nhập',
                'department_main_commissions_percent.min' => 'Giá trị không được nhỏ hơn 0',
                'department_main_commissions_percent.max' => 'Giá trị không được lớn hơn 100',


                'old_customer_discount_percent.min' => 'Giá trị không được nhỏ hơn 0',
                'old_customer_discount_supplies_percent.min' => 'Giá trị không được nhỏ hơn 0',
                'old_customer_discount_percent.max' => 'Giá trị không được lớn hơn 100',
                'old_customer_discount_supplies_percent.max' => 'Giá trị không được lớn hơn 100',

                'departments_support_commissions_percent.required' => 'Bắt buộc phải nhập',
                'departments_support_commissions_percent.min' => 'Giá trị không được nhỏ hơn 0',
                'departments_support_commissions_percent.max' => 'Giá trị không được lớn hơn 100',

                'attachment_passport.file' => 'File không hợp lệ',
                'attachment_passport.mimes' => 'File không hợp lệ',
                'attachment_passport.max' => 'File không được lớn hơn 10MB',
            ]
        );

        $json = new stdClass();

        if ($validate->fails()) {
            $json->success = false;
            $json->errors = $validate->errors();
            $json->message = "Sửa công ty thất bại!";
            return Response::json($json);
        }
        DB::beginTransaction();
        try {
            $company = Company::findOrFail($id);
            foreach ($request->promo_warehouse_ids as $promo_warehouse_id) {
                $warehouse = AccountingWarehouse::find($promo_warehouse_id);
                if ($warehouse->company_id != $company->id) {
                    DB::rollBack();
                    $json->success = false;
                    $json->message = "Kho không thuộc công ty!";
                }
            }

            $company->name = $request->name;
			$company->code = $request->code;
            $company->address = $request->address;
            $company->english_name = $request->english_name;
            $company->english_address = $request->english_address;
            $company->phone = $request->phone;
            $company->fax = $request->fax;
            $company->tax_code = $request->tax_code;
            $company->email = $request->email;
            $company->website = $request->website;
            $company->deputy_name = $request->deputy_name;
            $company->deputy_role = $request->deputy_role;
            $company->job_descriptions = $request->job_descriptions;
            $company->logo = $request->logo;
            $company->header = $request->header;
            $company->status = $request->status;
            $company->parent_id = $request->parent_id;

            $company->province_id = $request->province_id;
            $company->district_id = $request->district_id;
            $company->ward_id = $request->ward_id;
            $company->hamlet_id = $request->hamlet_id;
            $company->apartment_number = $request->apartment_number;

            $company->promo_warehouse_ids = $request->promo_warehouse_ids;
            $company->work_price = $request->work_price;
            $company->coefficient_price_service = $request->coefficient_price_service;
            $company->coefficient_price_service_outsource = $request->coefficient_price_service_outsource;
            $company->coefficient_price_delivery = $request->coefficient_price_delivery;
            $company->limit_export_debt_employee = $request->limit_export_debt_employee;
            $company->old_customer_discount_percent = $request->old_customer_discount_percent;
            $company->old_customer_discount_supplies_percent = $request->old_customer_discount_supplies_percent;
            $company->department_main_commissions_percent = $request->department_main_commissions_percent;
            $company->departments_support_commissions_percent = $request->departments_support_commissions_percent;
            $company->deposit_percent = $request->deposit_percent;
            $company->minimum_stipulation_effect_contract = $request->minimum_stipulation_effect_contract;
            $company->maximum_market_cost_percent = $request->maximum_market_cost_percent;
            $company->pre_deposit_fund_before_export = $request->pre_deposit_fund_before_export;

            $company->overdue_date_max_customer = $request->overdue_date_max_customer;
            $company->overdue_date_max_agency = $request->overdue_date_max_agency;
            $company->overdue_date_max_service = $request->overdue_date_max_service;
            $company->adjust_odd_balance = $request->adjust_odd_balance;
            $company->company_pay_km = $request->company_pay_km;
            $company->pay_value_order = $request->pay_value_order;
            $company->group_end_port = $request->group_end_port;
            $company->revenue_calculates_productivity_bonus = $request->revenue_calculates_productivity_bonus;
            $company->contract_performance_bonus_percent = $request->contract_performance_bonus_percent;
            $company->chapter_code = $request->chapter_code;
            $company->industry_code = $request->industry_code;

            if ($request->hasFile('attachment_passport')) {
                $fileName = $request->file('attachment_passport')->getClientOriginalName();
                $destinationPath = public_path('pdf');

                // Kiểm tra và tạo thư mục nếu chưa tồn tại
                if (!File::exists($destinationPath)) {
                    File::makeDirectory($destinationPath, 0755, true);
                }

                $filePath = $request->file('attachment_passport')->move($destinationPath, $fileName);
                $company->attachment_passport = '/pdf/' . $fileName;
            }
            $company->save();

            $json->success = true;
            $json->message = "Sửa công ty thành công!";
            DB::commit();
            return Response::json($json);
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }

    public function delete($id)
    {
        $company = Company::findOrFail($id);

        if ($company->canDelete()) {
            $company->delete();
            $message = array(
                "message" => "Xóa công ty thành công!",
                "alert-type" => "success"
            );
        } else {
            $message = array(
                "message" => "Công ty này đã được sử dụng!",
                "alert-type" => "warning"
            );
        }
        return redirect()->route('company.list')->with($message);
    }

    public function configSettlementPeriod($id)
    {
        $company = Company::query()->where('id', $id)->first();
        $lists = $company->config_settlement_period ? json_decode($company->config_settlement_period, true) : [];
        return view('common.companies.settlement_period', compact(['company', 'lists']));
    }

    public function storeConfigSettlementPeriod(Request $request)
    {
        $company = Company::query()->where('id', $request->company_id)->first();
        $company->config_settlement_period = json_encode($request->data ?? [], true);
        // validate năm chọn và các ngày trong kì quyết
        $invalid = false;
        $dataInvalid = [];
        $dataCheck = [];
        foreach ($request->data as $item) {
            if (!$item['year']) {
                $dataInvalid['Năm không được bỏ trống'];
            }
            if (isset($dataCheck[$item['year']])) {
                $invalid = true;
                $dataInvalid['Không được trùng năm'];
            }
            $dataCheck[$item['year']] = $item;
        }
        foreach ($request->data as $item) {
            foreach ($item['details'] as $key => $detail) {
                foreach ($dataCheck[$item['year']]['details'] as $keyCheckDetail => $checkDetail) {
                    if (Carbon::createFromFormat('d/m/Y', $detail['date_from'])->format('Y-m-d')  > Carbon::createFromFormat('d/m/Y', $checkDetail['date_from'])->format('Y-m-d') && Carbon::createFromFormat('d/m/Y', $detail['date_from'])->format('Y-m-d') <  Carbon::createFromFormat('d/m/Y',$checkDetail['date_to'])->format('Y-m-d') && $keyCheckDetail != $key) {
                        $invalid = true;
                        $dataInvalid[] = 'Năm '. $item['year']. ' Kỳ '. $detail['period'] .' có thời gian trùng lặp!';
                    }
                }
            }
        }
        if ($invalid) {
            return $this->responseErrors($dataInvalid[0]);
        }
        // to do
        $company->save();
        return $this->responseSuccess();
    }

    public function historyChangeRegulation($company_id) {
        $histories = CompanyRegulationHistory::query()->with(['employee_create' => function ($query) {
            $query->with(['info' => function ($q) {
                $q->select(['id', 'fullname', 'image']);
            }]);
        }])->where('company_id', $company_id)
            ->groupBy('created_by', 'updated_at')
            ->latest()->get();

        $histories = $histories->map(function ($item) {
            $item->created_by = $item->employee_create;
            $logs = CompanyRegulationHistory::query()->where([
                'company_id' => $item->company_id,
                'created_by' => $item->employee_create->id,
                'updated_at' => $item->updated_at
            ])->get();
            $item->logs = $logs;

            return $item;
        });

        return view('common.companies.regulation_history', compact('histories'));
    }

    public function getCustomerCareInterval($companyId) {
        $configIntervalCustomerCareObj = CompanyIntervalCustomerCare::query()->where('company_id', $companyId)->get();
        $configIntervalCustomerCare = $configIntervalCustomerCareObj->toArray();
        $count = count($configIntervalCustomerCare);
        for ($i = 0; $i < $count; $i++) {
            if ($i == 0) {
                $configIntervalCustomerCare[$i]['name'] = '<' . $configIntervalCustomerCare[$i]['month'] . ' tháng';
            } elseif ($i == $count - 1) {
                $configIntervalCustomerCare[$i]['name'] = '>' . $configIntervalCustomerCare[$i]['month'] . ' tháng';
            } else {
                $configIntervalCustomerCare[$i]['name'] = 'Từ ' . $configIntervalCustomerCare[$i - 1]['month'] . ' đến < ' . $configIntervalCustomerCare[$i]['month'] . ' tháng';
            }
        }
        return $this->responseSuccess($configIntervalCustomerCare);
    }

}

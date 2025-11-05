<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\ReportTemplate;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Services\Sale\PrintSupportAccountingService;
use App\Services\Sale\SupportAccountingService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SupportAccounting extends BaseModel
{
    protected $table = "support_accounting";

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            if ($model->contractable_type != ServiceContract::class && $model->contractable_type != ProjectContract::class && $model->contractable_type != ProjectQuotation::class) {
                $model->contractable_type = Contract::class;
                $model->save();
            }
        });
    }

    protected $fillable = [
        "contractable_id",
        "contractable_type",
        "product_export_id",
        "borrow_sell_id",
        'source_of_capital',
        'expected_effect_percent',
        'expected_effect',
        'status',
        "price_total",
        "price_product",
        "price_service_pack",
        "price_repair_service",
        "price_other_cost",
        "price_delivery_cost",

        "extra_total",
        "extra_product",
        "extra_service_pack",
        "extra_repair_service",
        "extra_other_cost",
        "extra_delivery_cost",

        "discount_total",
        "discount_product",
        "discount_service_pack",
        "discount_repair_service",
        "discount_other_cost",
        "discount_delivery_cost",

        "before_vat_total",
        "before_vat_product",
        "before_vat_service_pack",
        "before_vat_repair_service",
        "before_vat_other_cost",
        "before_vat_delivery_cost",

        "discount_rate_total",
        "discount_rate_product",
        "discount_rate_service_pack",
        "discount_rate_repair_service",
        "discount_rate_other_cost",
        "discount_rate_delivery_cost",

        "net_price_total",
        "net_price_product",
        "net_price_service_pack",
        "net_price_repair_service",
        "net_price_other_cost",
        "net_price_delivery_cost",

        "after_discount_total",
        "after_discount_percent",
        "after_discount_product",
        "after_discount_service_pack",
        "after_discount_repair_service",
        "after_discount_other_cost",
        "after_discount_delivery_cost",


        "commission_cost",
        "commission_cost_percent",
        "take_from_extra",
        "vat_extra_cost_percent",
        "vat_extra_cost",
        "commission_cost_reduce",
        "customer_extra_cost",
        "customer_cost",
        "market_development_percent",
        "market_development_cost",
        "tndn_tax",
        "tndn",
        "cptt_tax",
        "market_development_tax",
        "employee_get_before_tndn",
        "employee_get",

        "gain_from_contract",
        "sale_commission",
        "commission_get_percent",
        "commission_get",

        "risk_fund_percent",
        "risk_fund_amount",
        "capital_cost",

        "total_contract_execution_costs",
        "contract_execution_costs",
        'market_costs',
        "gross_profit",
        "gross_profit_tax",
        "contract_tndn",
        "interest_after_tax",
        'extra_profit',
        "effective_performance_of_contract",

        'project_department_percent',
        'project_department_commission',
        'project_company_percent',
        'project_company_commission',

        'profit_after_regulation_department_percent_regulation',
        'profit_after_regulation_department_percent_requested',
        'profit_after_regulation_department_percent_approved',
        'profit_after_regulation_department_amount'
    ];

    /**
     * @return MorphTo
     */
    public function contractable()
    {
        return $this->morphTo();
    }

    /**
     * @return HasMany
     */
    public function departments()
    {
        return $this->hasMany(SupportAccountingDepartment::class);
    }

    /**
     * @return HasOne
     */
    public function department_main()
    {
        return $this->hasOne(SupportAccountingDepartment::class)->where('is_main', true);
    }

    /**
     * @return HasMany
     */
    public function departments_support()
    {
        return $this->hasMany(SupportAccountingDepartment::class)->where('is_main', false);
    }

    /**
     * @return HasOne
     */
    public function department_request()
    {
        return $this->hasOne(SupportAccountingDepartmentDetail::class)->where('type', 2);
    }

    /**
     * @return HasOne
     */
    public function department_approved() {
        return $this->hasOne(SupportAccountingDepartmentDetail::class)->where('type', 3);
    }

    /**
     * @return HasMany
     */
    public function department_details() {
        return $this->hasMany(SupportAccountingDepartmentDetail::class);
    }

    /**
     * @return HasMany
     */
    public function employees()
    {
        return $this->hasMany(SupportAccountingEmployee::class);
    }

    /**
     * @return BelongsTo
     */
    public function product_export()
    {
        return $this->belongsTo(ProductExport::class);
    }

    /**
     * @return BelongsTo
     */
    public function borrow_sell()
    {
        return $this->belongsTo(BorrowSell::class);
    }

    /**
     * @param $request
     * @return Builder
     */
    public static function searchByFilter($request)
    {
        $query = self::with([
            'contractable',
            'product_export',
            'borrow_sell'
        ]);

        if (!empty($request->contract_code) || !empty($request->customer) || !empty($request->employee)) {
            $query->whereHasMorph('contractable', [ServiceContract::class, Contract::class, ProjectContract::class],
                function ($q) use ($request) {
                    if (!empty($request->contract_code)) {
                        $q->where('code', 'like', '%' . $request->contract_code . '%');
                    }
                    if (!empty($request->customer)) {
                        $q->where('customer_id', $request->customer);
                    }
                    if (!empty($request->employee)) {
                        $q->where('created_by', $request->employee);
                    }
                });
        }

        if (!empty($request->startDate)) {
            $query->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $query->where('created_at', '<=', addDay($request->endDate));
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query;
    }

    public function getPrintTemplate()
    {
        $template = ReportTemplate::where('id', ReportTemplate::HACH_TOAN)->firstOrFail();
        $template = fillReport($template->template, $this->getPrintData());

        return clearNull($template);
    }

    public function getShortPrintTemplate()
    {
        $template = ReportTemplate::where('id', ReportTemplate::HACH_TOAN_RUT_GON)->firstOrFail();
        $template = fillReport($template->template, $this->getPrintData());
        return clearNull($template);
    }

    public function getPrintData()
    {
        $contract = $this->contractable;
        $result = [];
        $result['NGAY'] = Carbon::now()->day;
        $result['THANG'] = Carbon::now()->month;
        $result['NAM'] = Carbon::now()->year;
        $result['TEN_CONG_TY'] = $contract->company_name;
        $result['SO_HOP_DONG'] = $contract->code;
        $result['KHACH_HANG'] = $contract->customer_name;
        $result['DAI_DIEN_GIAO_DICH'] = $contract->customer_type == Customer::CA_NHAN ? $contract->customer_name : $contract->customer_contact_name;
        $result['NGUOI_DAI_DIEN'] = $contract->deputy_name;
        $result['CHUC_VU_NGUOI_DAI_DIEN'] = $contract->deputy_role;
        $result['NVKD'] = $contract->employee_create->fullname;
        $result['PHONG_BAN'] = $contract->department_name;
        $result['DIEN_THOAI_NVKD'] = $contract->employee_create->info->telephone;

        $result['GIA_CTY'] = formatCurrency($this->price_total);
        $result['GIA_HANG_HOA'] = formatCurrency($this->price_product);
        $result['GIA_GOI_DV'] = formatCurrency($this->price_service_pack);
        $result['GIA_DV_SUA_CHUA'] = formatCurrency($this->price_repair_service);
        $result['GIA_CHI_KHI_KHAC'] = formatCurrency($this->price_other_cost);
        $result['GIA_VAN_CHUYEN'] = formatCurrency($this->price_delivery_cost);

        $result['SAU_GG_CTY'] = formatCurrency($this->after_discount_total);
        $result['SAU_GG_HANG_HOA'] = formatCurrency($this->after_discount_product);
        $result['SAU_GG_GOI_DV'] = formatCurrency($this->after_discount_service_pack);
        $result['SAU_GG_DV_SUA_CHUA'] = formatCurrency($this->after_discount_repair_service);
        $result['SAU_GG_CHI_KHI_KHAC'] = formatCurrency($this->after_discount_other_cost);
        $result['SAU_GG_VAN_CHUYEN'] = formatCurrency($this->after_discount_delivery_cost);

        $result['GIA_TT_CTY'] = formatCurrency($this->before_vat_total);
        $result['GIA_TT_HANG_HOA'] = formatCurrency($this->before_vat_product);
        $result['GIA_TT_GOI_DV'] = formatCurrency($this->before_vat_service_pack);
        $result['GIA_TT_DV_SUA_CHUA'] = formatCurrency($this->before_vat_repair_service);
        $result['GIA_TT_CHI_KHI_KHAC'] = formatCurrency($this->before_vat_other_cost);
        $result['GIA_TT_VAN_CHUYEN'] = formatCurrency($this->before_vat_delivery_cost);

        $result['DM_GG_CTY'] = formatCurrency($this->discount_rate_total);
        $result['DM_GG_HANG_HOA'] = formatCurrency($this->discount_rate_product);
        $result['DM_GG_GOI_DV'] = formatCurrency($this->discount_rate_service_pack);
        $result['DM_GG_DV_SUA_CHUA'] = formatCurrency($this->discount_rate_repair_service);
        $result['DM_GG_CHI_KHI_KHAC'] = formatCurrency($this->discount_rate_other_cost);
        $result['DM_GG_VAN_CHUYEN'] = formatCurrency($this->discount_rate_delivery_cost);

        $result['GIA_NET_CTY'] = formatCurrency($this->net_price_total);
        $result['GIA_NET_HANG_HOA'] = formatCurrency($this->net_price_product);
        $result['GIA_NET_GOI_DV'] = formatCurrency($this->net_price_service_pack);
        $result['GIA_NET_DV_SUA_CHUA'] = formatCurrency($this->net_price_repair_service);
        $result['GIA_NET_CHI_KHI_KHAC'] = formatCurrency($this->net_price_other_cost);
        $result['GIA_NET_VAN_CHUYEN'] = formatCurrency($this->net_price_delivery_cost);

        $result['HOA_HONG_%'] = truncate_number($this->commission_cost_percent);
        $result['HOA_HONG'] = formatCurrency($this->commission_cost);
        $result['KHACH_GUI'] = formatCurrency($this->extra_total);
        $result['KHACH_GUI_%'] = truncate_number($this->extra_total / $this->price_total * 100, 2);

        $result['THUE_KHACH_GUI'] = formatCurrency($this->vat_extra_cost);
        $result['THUE_KHACH_GUI_%'] = truncate_number($this->vat_extra_cost_percent);
        $result['CAC_KHOAN_PHAI_THU_PHAN_KHACH_GUI'] = formatCurrency($this->take_from_extra);
        $result['HOA_HONG_KHAU_TRU_PHAN_GUI'] = formatCurrency($this->commission_cost_reduce);
        $result['TRA_KHACH_GUI'] = formatCurrency($this->customer_extra_cost);
        $result['KD_TRA_KH'] = formatCurrency($this->customer_cost);
//        $result['KD_TRA_KH_%'] = truncate_number($this->customer_cost/$this->cost_before_vat * 100);
        $result['CP_THI_TRUONG_%'] = truncate_number($this->market_development_percent);
        $result['CP_THI_TRUONG'] = formatCurrency($this->market_development_cost);
        $result['THUE_CP_THI_TRUONG_%'] = truncate_number($this->cptt_tax);
        $result['THUE_CP_THI_TRUONG'] = formatCurrency($this->market_development_tax);

        $result['KD_HUONG'] = formatCurrency($this->employee_get_before_tndn);
        $result['TNDN_%'] = truncate_number($this->tndn_tax);
        $result['TNDN'] = formatCurrency($this->tndn);

        $result['CHENH_LECH_KD_HUONG'] = formatCurrency($this->employee_get);
        $result['HOP_DONG_THU_VE'] = formatCurrency($this->gain_from_contract);
//        $result['HOP_DONG_THU_VE_%'] = truncate_number($this->gain_from_contract/$this->total_price * 100, 2);
        $result['DOANH_SO_TINH_HOA_HONG'] = formatCurrency($this->sale_commission);
//        $result['DOANH_SO_TINH_HOA_HONG_%'] = truncate_number($this->sale_commission/$this->net_price * 100, 2);
        $result['TI_LE_TINH_DOANH_THU'] = formatCurrency($this->revenue_calculate);
        $result['TI_LE_TINH_DOANH_THU_%'] = truncate_number($this->revenue_calculate_percent);
        $result['HOA_HONG_DUOC_HUONG'] = formatCurrency($this->commission_get);
        $result['HOA_HONG_DUOC_HUONG_%'] = truncate_number($this->commission_get_percent);

        $result['PHAN_CHIA_TI_LE_THUONG'] = formatCurrency(($this->employee_get > 0 ? $this->employee_get : 0) + $this->commission_get);
        $result['CHENH_LECH'] = formatCurrency($this->employee_get > 0 ? $this->employee_get : 0);
        $result['CHENH_LECH_KD_%'] = truncate_number($this->diff_employee_percent);
        $result['CHENH_LECH_KD'] = formatCurrency($this->diff_employee_amount);
        $result['CHENH_LECH_TP_%'] = truncate_number($this->diff_department_lead_percent);
        $result['CHENH_LECH_TP'] = formatCurrency($this->diff_department_lead_amount);
        $result['CHENH_LECH_TBP_%'] = truncate_number($this->diff_part_lead_percent);
        $result['CHENH_LECH_TBP'] = formatCurrency($this->diff_part_lead_amount);

        $result['HOA_HONG_PC'] = formatCurrency($this->commission_get);
        $result['HOA_HONG_KD_%'] = truncate_number($this->commission_employee_percent);
        $result['HOA_HONG_KD'] = formatCurrency($this->commission_employee_amount);
        $result['HOA_HONG_TP_%'] = truncate_number($this->commission_department_lead_percent);
        $result['HOA_HONG_TP'] = formatCurrency($this->commission_department_lead_amount);
        $result['HOA_HONG_TBP_%'] = truncate_number($this->commission_part_lead_percent);
        $result['HOA_HONG_TBP'] = formatCurrency($this->commission_part_lead_amount);

        $result['QUY_THUONG_%'] = truncate_number($this->risk_fund);
        $result['QUY_THUONG'] = formatCurrency($this->risk_fund_amount);

        $result['GHI_CHU_DUYET'] = $contract->valid_comment;
        $approver = Employee::where('id', $contract->valid_approver_id)
            ->with([
                'roles' => function ($q) {
                    $q->orderBy('employee_has_roles.position');
                },
                'info'
            ])
            ->first();
        $result['NGUOI_DUYET'] = $approver->info->fullname;
        $result['CHUC_VU_NGUOI_DUYET'] = $approver->roles[0]->display_name;
        $result['DIEN_THOAI_NGUOI_DUYET'] = $approver->info->telephone;
        return $result;
    }

    public static function getDataForAccountingCost($contract, $sum_amount_after_extra)
    {
        $contract_accounting = $contract->support_accounting;
        $diff_employee_amount_receive = 0;
        $commission_employee_amount = 0;
        $total = 0;
        $customer_cost = 0;
        if ($contract_accounting) {
            $diff_employee_amount_receive = $sum_amount_after_extra / $contract->cost_after_sale * $contract_accounting->diff_employee_amount;
            $commission_employee_amount = $sum_amount_after_extra / $contract->cost_after_sale * $contract_accounting->commission_employee_amount;
            $total = $diff_employee_amount_receive + $commission_employee_amount;
            $customer_cost = $sum_amount_after_extra / $contract->cost_after_sale * $contract_accounting->customer_cost;
        }
        return [
            $diff_employee_amount_receive,
            $commission_employee_amount,
            $total,
            $customer_cost
        ];
    }

    public static function getRules()
    {
        return [
            'market_development_percent' => 'required|numeric|min:0|max:100',
            'market_development_cost' => 'required|numeric|min:0|max:999999999',
            'commission_get_percent' => 'required|numeric|min:0|max:100',
            'commission_get' => 'required|numeric|min:0|max:999999999',
            'total_commission_get' => 'required|numeric|min:0|max:999999999',
            'tndn_tax' => 'required|numeric|min:0|max:100',
            'cptt_tax' => 'required|numeric|min:0|max:100'
        ];
    }

    /**
     * @param $contract
     * @param $contract_type
     * @param $request
     * @return array|string|string[]|null
     * in dự kiến hạch toán
     */
    public function printExpectAccounting($contract, $contract_type, $request)
    {
        $support_accounting = SupportAccountingService::calculate($contract, $contract_type, $request,
            true, null, null, false);

        $template = (new PrintSupportAccountingService($support_accounting))->getPrintTemplate();
        return $template;
    }

    public static function sumHasAccount ($number_account, $contractable_id, $contractable_type, $customer_id)
    {
        $account = Account::query()->where('identify_number', $number_account)->first();
        $acc = AccountDetail::query()
            ->select([DB::raw("SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as sum_has")])
            ->where('account_id', $account->id)
            ->where('contractable_id', $contractable_id)
            ->where('contractable_type', $contractable_type)
            ->where('customer_id', $customer_id)
            ->whereIn('invoiceable_type', [BillIncome::class, BillIncomeReport::class, BillAdjustDept::class])
            ->first();

        return $acc->sum_has ?? 0;
    }

    public static function getSupportAccounting()
    {
        return SupportAccounting::query()
            ->with([
                'departments.objectable.lead.info',
                'departments.employees.employee.info',
                'employees.support_accounting_department'
            ])
            ->select(['id', 'contractable_id', 'contractable_type', 'product_export_id', 'borrow_sell_id',
                DB::raw("CONCAT(contractable_id,'-', contractable_type) as key_group")
            ])
            ->get()->groupBy('key_group');

    }
}

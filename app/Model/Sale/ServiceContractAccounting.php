<?php

namespace App\Model\Sale;

use App\Employee;
use App\Model\Common\ReportTemplate;
use Auth;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class ServiceContractAccounting extends Model
{
    protected $table = "service_contract_accounting";

    protected $fillable = [
        "service_contract_id",
        "commission_cost",
        "commission_cost_percent",
        "take_from_extra",
        "vat_extra_cost_percent",
        "vat_extra_cost",
        "commission_cost_reduce",
        "customer_extra_cost",
        "customer_cost",
        "tndn_tax",
        "cptt_tax",
        "cost_for_market_development",
        "diff_department_lead_percent",
        "diff_part_lead_percent",
        "commission_department_lead_percent",
        "commission_part_lead_percent",
        "risk_fund",
        "capital_cost",
        "market_development_percent",
        "market_development_cost",
        "commission_get_percent",
        "market_development_tax",
        "employee_get_before_tndn",
        "tndn",
        "employee_get",
        "gain_from_contract",
        "sale_commission",
        "commission_get",
        "diff_employee_percent",
        "diff_employee_amount",
        "diff_department_lead_amount",
        "diff_part_lead_amount",
        "commission_employee_percent",
        "commission_employee_amount",
        "commission_department_lead_amount",
        "commission_part_lead_amount",
        "risk_fund_amount",
        "total_contract_execution_costs",
        "gross_profit",
        "gross_profit_tax",
        "contract_tndn",
        "interest_after_tax",
        "effective_performance_of_contract",
        "contract_execution_costs",
        "price_total",
        "price_product",
        "price_service_pack",
        "price_repair_service",
        "price_other_cost",
        "price_delivery_cost",
        "discount_total",
        "discount_product",
        "discount_service_pack",
        "discount_repair_service",
        "discount_other_cost",
        "discount_delivery_cost",
        "extra_total",
        "extra_product",
        "extra_service_pack",
        "extra_repair_service",
        "extra_other_cost",
        "extra_delivery_cost",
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
        "before_vat_total",
        "before_vat_product",
        "before_vat_service_pack",
        "before_vat_repair_service",
        "before_vat_other_cost",
        "before_vat_delivery_cost"
    ];

    public function service_contract()
    {
        return $this->belongsTo(ServiceContract::class);
    }

    public function calculate($request, $save = true)
    {
        $service_contract = $this->service_contract;
        $data = $service_contract->getAccountingInfo();
        $unset_variables = ['id', 'code', 'valid_approve_document', 'valid_date'];
        foreach ($unset_variables as $variable) {
            unset($data[$variable]);
        }
        $data['market_development_percent'] = $request->market_development_percent;
        $data['market_development_cost'] = $request->market_development_cost;
        $data['commission_get_percent'] = $request->commission_get_percent;
        $data['cptt_tax'] = $request->cptt_tax;
        $data['tndn_tax'] = $request->tndn_tax;
        $data['market_development_tax'] = round($data['market_development_cost'] * $data['cptt_tax'] / 100);
        $data['employee_get_before_tndn'] = $data['before_vat']['total'] - $data['net_price']['total'] - $data['commission_cost'] - $data['extra']['total'] - $data['market_development_cost'];
        $data['tndn'] = $data['employee_get_before_tndn'] >= 0 ? ($data['employee_get_before_tndn'] * $data['tndn_tax'] / 100) : 0;
        $data['employee_get'] = $data['employee_get_before_tndn'] - $data['tndn'];
        $employee_get = $data['employee_get'] >= 0 ? $data['employee_get'] : 0;
        $data['gain_from_contract'] = $data['before_vat']['total'] - $data['customer_cost'] - $data['market_development_cost'] - $employee_get;
        $data['sale_commission'] = $data['net_price']['product'] + $data['net_price']['service_pack'] + $data['net_price']['repair_service'];
        if ($data['employee_get'] < 0) {
            $data['sale_commission'] += $data['employee_get'];
        }
        $data['commission_get'] = round($data['sale_commission'] * $data['commission_get_percent'] / 100);
        $data['diff_employee_percent'] = 100 - $data['diff_department_lead_percent'] - $data['diff_part_lead_percent'];
        $data['diff_employee_amount'] = round($employee_get * $data['diff_employee_percent'] / 100);
        $data['diff_department_lead_amount'] = round($employee_get * $data['diff_department_lead_percent'] / 100);
        $data['diff_part_lead_amount'] = round($employee_get * $data['diff_part_lead_percent'] / 100);
        $data['commission_employee_percent'] = 100 - $data['commission_department_lead_percent'] - $data['commission_part_lead_percent'];
        $data['commission_employee_amount'] = round($data['commission_get'] * $data['commission_employee_percent'] / 100);
        $data['commission_department_lead_amount'] = round($data['commission_get'] * $data['commission_department_lead_percent'] / 100);
        $data['commission_part_lead_amount'] = round($data['commission_get'] * $data['commission_part_lead_percent'] / 100);
        $data['risk_fund_amount'] = round($data['risk_fund'] * $data['sale_commission'] / 100);
        $data['total_contract_execution_costs'] = $request->total_contract_execution_costs;
        $data['gross_profit'] = $data['gain_from_contract'] - $data['capital_cost'] - $data['total_contract_execution_costs'] - $employee_get - $data['commission_get'] - $data['vat_extra_cost'] - $data['tndn'];
        $data['gross_profit_tax'] = $data['after_discount']['total'] - $data['capital_cost'] - $data['total_contract_execution_costs'];
        $data['contract_tndn'] = round($data['gross_profit_tax'] * $data['tndn_tax'] / 100);
        $data['interest_after_tax'] = $data['gross_profit'] - $data['contract_tndn'] - $data['commission_get'];
        $data['effective_performance_of_contract'] = $data['interest_after_tax'] / $data['net_price']['total'] * 100;
        $data['contract_execution_costs'] = json_encode($request->contract_execution_costs);

        $serialize = ['price', 'discount', 'extra', 'discount_rate', 'net_price', 'after_discount', 'before_vat'];
        foreach ($serialize as $str) {
            foreach ($data[$str] as $key => $value) {
                $key = $str . '_' . $key;
                $data[$key] = $value;
            }
            unset($data[$str]);
        }
        $this->fill($data);
        if ($save) {
            $this->save();
        }
    }

    public function getPrintTemplate() {
        $template = ReportTemplate::where('id', ReportTemplate::HDDV_HACH_TOAN)->firstOrFail();
        $template = fillReport($template->template, $this->getPrintData());
        return clearNull($template);
    }

    public function getShortPrintTemplate() {
        $template = ReportTemplate::where('id', ReportTemplate::HDDV_HACH_TOAN_RUT_GON)->firstOrFail();
        $template = fillReport($template->template, $this->getPrintData());
        return clearNull($template);
    }

    public function getPrintData()
    {
        $contract = $this->service_contract;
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

        $result['GG_CTY'] = formatCurrency($this->discount_total);
        $result['GG_HANG_HOA'] = formatCurrency($this->discount_product);
        $result['GG_GOI_DV'] = formatCurrency($this->discount_service_pack);
        $result['GG_DV_SUA_CHUA'] = formatCurrency($this->discount_repair_service);
        $result['GG_CHI_KHI_KHAC'] = formatCurrency($this->discount_other_cost);
        $result['GG_VAN_CHUYEN'] = formatCurrency($this->discount_delivery_cost);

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
        $result['KHACH_GUI_%'] = truncate_number($this->extra_total/$this->price_total * 100, 2);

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
                'roles' => function($q) {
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

    public static function getDataForAccountingCost($contract, $sum_amount_allocated, $is_merchandise = false)
    {
        $contract_accounting = ServiceContractAccounting::query()->where('service_contract_id', $contract->id)->first();

        $diff_employee_amount_receive = 0;
        $commission_employee_amount = 0;
        $total = 0;
        $customer_cost = 0;
        if ($contract_accounting) {
            if (!$is_merchandise) {
                // Giá trị dịch vụ trên HĐ trước thuế
                $before_vat = $contract_accounting->before_vat_service_pack + $contract_accounting->before_vat_repair_service;
            } else {
                // Tổng giá trị hàng hóa trên HD trước thuế
                $before_vat = $contract_accounting->before_vat_product;
            }
            $diff_employee_amount_receive = $sum_amount_allocated / $before_vat * $contract_accounting->diff_employee_amount;
            $commission_employee_amount = $sum_amount_allocated / $before_vat * $contract_accounting->commission_employee_amount;
            $total = $diff_employee_amount_receive + $commission_employee_amount;
            $customer_cost = $sum_amount_allocated / $before_vat * $contract_accounting->customer_cost;
        }
        return [
            $diff_employee_amount_receive,
            $commission_employee_amount,
            $total,
            $customer_cost
        ];
    }
}

<?php

namespace App\Services\Sale;

use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;

class PrintWrSupportAccountingService
{
    protected $accounting;
    protected $contract;
    protected $print_short;

    public function __construct($accounting, $contract, $print_short = false)
    {
        $this->accounting = $accounting;
        $this->contract = $contract;
        $this->print_short = $print_short;
    }

    public function getPrintTemplate()
    {
        $template = ReportTemplate::where('id', ReportTemplate::HACH_TOAN_2)->firstOrFail();

        $template = fillReport($template->template, $this->getPrintData($template));

        return clearNull($template);
    }

    public function getPrintData($template)
    {
        $result = [];
        $arrays = ['BANG_THUC_HIEN_HOP_DONG', 'BANG_PHONG_THUC_HIEN', 'BANG_PHONG_HO_TRO', 'DU_KIEN_KET_QUA_KINH_DOANH'];

        $indexTable = [];

        $i = 0;
        foreach ($arrays as $index => $val) {
            if (str_contains($template->template, $val)) {
                $i += 1;
                $indexTable[$val] = $i;
            } else {
                $indexTable[$val] = null;
            }
        }
        $result['BANG_THUC_HIEN_HOP_DONG'] = $this->basicTable($indexTable['BANG_THUC_HIEN_HOP_DONG'] , $this->print_short);
        $result['BANG_PHONG_THUC_HIEN'] = $this->getDepartmentMainTable($indexTable['BANG_PHONG_THUC_HIEN'], $this->print_short);
//
//        $result['BANG_PHONG_HO_TRO'] = $this->getDepartmentSupportTable($indexTable['BANG_PHONG_HO_TRO'], $this->print_short);

        if (\Auth::user()->isRole('Giám đốc') || \Auth::user()->isRole('Ban giám đốc')) {
            if (str_contains($template->template, 'BANG_PHONG_HO_TRO')) {
                $departments = $this->accounting['departments_support'];

                $index = $indexTable['DU_KIEN_KET_QUA_KINH_DOANH'] + (count($departments) -1);
            } else {
                $index = $indexTable['DU_KIEN_KET_QUA_KINH_DOANH'];
            }
            $result['DU_KIEN_KET_QUA_KINH_DOANH'] = $this->getBusinessResult($index, $this->print_short);

        }

        $contract =  $this->contract;
//
        $result['SO_HOP_DONG'] = $contract->code;
        $result['NHAN_VIEN'] = $contract->status == 6 ? $contract->employee_create->info->fullname.'<br>' : $contract->employee_create->info->fullname;
        $result['BO_PHAN'] = $contract->department_name;
        $result['KHACH_HANG'] = $contract->customer_name;
        $result['DAI_DIEN_GIAO_DICH'] = $contract->customer_type == Customer::CA_NHAN ? $contract->customer_name : $contract->customer_contact_name;
        $result['NGUOI_DUYET'] = $contract->status == 6 ?  ($contract->approver->fullname ??  '') . '<br>Đã duyệt'  : ($contract->approver->fullname ??  '');
        $result['GHI_CHU_DUYET_HIEU_LUC'] = $contract->valid_comment ? "Ghi chú duyệt hiệu lực: ".$contract->valid_comment  : "";

        return $result;
    }

    public function caculate($accounting) {
        $company = auth()->user()->info->company;
        $accounting['contingency_expense_percent'] = @$accounting['contingency_expense_percent'] ?? 0;
        $contingency_expense = $accounting['contingency_expense_percent'] / 100 * ($accounting['before_vat']['repair'] + $accounting['before_vat']['product']);
        $accounting['contingency_expense'] = $contingency_expense;

        if($accounting['remaining_quota'] > 0){
            $accounting['business_expense'] = $accounting['extra']['total'] - $accounting['extra']['delivery_cost'] + $accounting['market_cost']
                + $accounting['remaining_quota'] - $accounting['contract_performance_bonus_before_vat'];
        } else {
            $accounting['business_expense'] = $accounting['extra']['total'] - $accounting['extra']['delivery_cost'] + $accounting['market_cost']
                - $accounting['contract_performance_bonus_before_vat'];
        }




        if ($accounting['created_at'] <= '2023-07-01') {
            $condition_value = $accounting['remaining_quota'] - $accounting['contingency_expense'];
            if($accounting['remaining_quota'] >= 0 && $condition_value >= 0) {
                $commission_sale = $accounting['net_price']['repair']['total'] + $accounting['net_price']['product'];
            } else {
                $commission_sale = $accounting['net_price']['repair']['total'] + $accounting['net_price']['product'] + $accounting['remaining_quota'] - $accounting['contingency_expense'];
            }
        } else {
            $commission_sale = $accounting['base_commission_sale'] - $accounting['contingency_expense'] + ($accounting['remaining_quota'] < 0 ? $accounting['remaining_quota'] : 0);
        }


        $accounting['commission_sale'] = $commission_sale;
        $accounting['remaining_quota_percent'] = $accounting['remaining_quota'] / $accounting['net_price']['total']  * 100;
        $contract_performance_bonus_percent = $company->contract_performance_bonus_percent ?? 0;
        $condition_value = $accounting['extra']['total'] - $accounting['extra']['delivery_cost'] +
        $accounting['market_cost'] + $accounting['remaining_quota'];
        $before_vat = $condition_value;

        $accounting['contract_performance_bonus'] = $this->getContractPerformanceBonus($accounting);

        $accounting['total_contract_received'] = $this->getTotalContractReceived($accounting);


        $commission_sale_percent = $accounting['department_main']['regulation']['commission_sale_percent'];

        $accounting['department_main']['commission_sale_percent'] = $commission_sale_percent;
        $accounting['department_main']['commission_sale'] = $commission_sale_percent * $accounting['commission_sale'] / 100;
        $accounting['department_main']['month_percent'] = !isset($accounting['department_main']['month_percent']) ? $accounting['department_main']['regulation']['month_percent'] : $accounting['department_main']['month_percent'];
        $accounting['department_main']['after_commission_percent'] = !isset($accounting['department_main']['after_commission_percent']) ? $accounting['department_main']['regulation']['after_commission_percent'] : $accounting['department_main']['after_commission_percent'];
        $accounting['department_main']['commission_get_percent'] = $accounting['department_main']['month_percent'] +  $accounting['department_main']['after_commission_percent'];
        $accounting['department_main']['month_amount'] = $accounting['department_main']['month_percent'] * $accounting['department_main']['commission_sale'] / 100;
        $accounting['department_main']['after_settlement_amount'] = $accounting['department_main']['after_commission_percent'] *  $accounting['department_main']['commission_sale'] / 100;
        $accounting['department_main']['commission_get'] = $accounting['department_main']['month_amount'] + $accounting['department_main']['after_settlement_amount'];
        $accounting['department_main']['employee_percent'] = !isset($accounting['department_main']['month_employee_percent']) ? $accounting['department_main']['regulation']['employee_percent'] : $accounting['department_main']['month_employee_percent'];
        $accounting['department_main']['contract_discount_rate_after_vat'] = @$accounting['discount_rate_after_vat'] ? $accounting['discount_rate_after_vat'] : 0;
        $accounting['department_main']['part_percent'] = !isset($accounting['department_main']['month_part_lead_percent']) ? $accounting['department_main']['regulation']['part_percent'] : $accounting['department_main']['month_part_lead_percent'];
        $accounting['department_main']['department_percent'] = !isset($accounting['department_main']['month_department_lead_percent']) ? $accounting['department_main']['regulation']['department_percent'] : $accounting['department_main']['month_department_lead_percent'];


        $accounting['department_main']['diff_employee_percent'] = !isset($accounting['department_main']['diff_employee_percent']) ?
            ($accounting['department_main']['regulation']['diff_employee_percent'] || $accounting['department_main']['regulation']['employee_percent']) : $accounting['department_main']['diff_employee_percent'];

        $accounting['department_main']['diff_part_lead_percent'] = !isset($accounting['department_main']['diff_part_lead_percent']) ?
            ($accounting['department_main']['regulation']['diff_part_lead_percent'] || $accounting['department_main']['regulation']['part_percent']) : $accounting['department_main']['diff_part_lead_percent'];

        $accounting['department_main']['diff_department_lead_percent'] = !isset($accounting['department_main']['diff_department_lead_percent']) ?
            ($accounting['department_main']['regulation']['diff_department_lead_percent'] || $accounting['department_main']['regulation']['department_percent']) : $accounting['department_main']['diff_department_lead_percent'];

        $accounting['department_main']['diff_employee_amount'] = $accounting['department_main']['diff_employee_percent'] * $accounting['contract_performance_bonus']['after_vat'] / 100;


        $accounting['department_main']['diff_part_amount'] = $accounting['department_main']['diff_part_lead_percent'] * $accounting['contract_performance_bonus']['after_vat'] / 100;
        $accounting['department_main']['diff_department_amount'] = $accounting['department_main']['diff_department_lead_percent'] * $accounting['contract_performance_bonus']['after_vat'] / 100;


        $accounting['department_main']['diff'] = $accounting['department_main']['diff_employee_amount'] + $accounting['department_main']['diff_part_amount'] +  $accounting['department_main']['diff_department_amount'];


        $accounting['department_main']['month_part_lead_percent'] = !isset($accounting['department_main']['month_part_lead_percent']) ?
            ($accounting['department_main']['regulation']['diff_part_lead_percent'] || $accounting['department_main']['regulation']['part_percent']) : $accounting['department_main']['month_part_lead_percent'];

        $accounting['department_main']['month_employee_percent'] = !isset($accounting['department_main']['month_employee_percent']) ?
            ($accounting['department_main']['regulation']['diff_employee_percent'] || $accounting['department_main']['regulation']['employee_percent']) : $accounting['department_main']['month_employee_percent'];

        $accounting['department_main']['month_department_lead_percent'] = !isset($accounting['department_main']['month_employee_percent']) ?
            ($accounting['department_main']['regulation']['diff_department_lead_percent'] || $accounting['department_main']['regulation']['department_percent']) : $accounting['department_main']['month_department_lead_percent'];

        $accounting['department_main']['month_part_amount'] = $accounting['department_main']['month_part_lead_percent'] * $accounting['department_main']['month_amount'] / 100;
        $accounting['department_main']['month_department_amount'] = $accounting['department_main']['month_department_lead_percent'] * $accounting['department_main']['month_amount'] / 100;
        $accounting['department_main']['month_employee_amount'] = $accounting['department_main']['month_employee_percent'] * $accounting['department_main']['month_amount'] / 100;


//        $accounting['department_main']['diff_employee_percent'] = !isset($accounting['department_main']['month_employee_percent']) ?
//            ($accounting['department_main']['regulation']['diff_employee_percent'] || $accounting['department_main']['regulation']['employee_percent']) : $accounting['department_main']['month_employee_percent'];
//
//
//        this.diff_employee_percent = this.approved?.diff_employee_percent || this.request?.diff_employee_percent || this.regulation.diff_employee_percent || this.regulation.employee_percent;
//            this.diff_part_lead_percent = this.approved?.diff_part_lead_percent || this.request?.diff_part_lead_percent || this.regulation.diff_part_lead_percent || this.regulation.part_percent;
//            this.diff_department_lead_percent = this.approved?.diff_department_lead_percent || this.request?.diff_department_lead_percent || this.regulation.diff_department_lead_percent || this.regulation.department_percent;

        if(@$accounting['department_main']['risk_fund']) {
            $risk_fund = $accounting['department_main']['risk_fund'];
        } elseif (@$accounting['department_main']['risk_fund_percent']) {
            $risk_fund = $accounting['department_main']['risk_fund_percent'];
        }

        $accounting['department_main']['risk_fund'] = $risk_fund;
        $accounting['department_main']['risk_fund_amount'] = $risk_fund * $accounting['department_main']['commission_sale'] / 100;


        $employee_commission = $accounting['department_main']['commission_get'] + array_sum(array_column($accounting['departments_support'],'commission_get'));
        $contract_execution_costs = [
            'employee_commission' => $employee_commission,
            'delivery_cost' => @$accounting['$accounting'],
            'loading_cost' => 0,
            'install_cost' => 0,
            'transfer_cost' => 0,
            'money_transfer_cost' => 0,
            'stock_interest_cost' => 0,
            'receiving_guests' => 0,
            'other_cost' => 0,
        ];

        $accounting['total_contract_execution_costs'] = array_sum($contract_execution_costs);
        $accounting['employee_commission'] = $employee_commission;
        $accounting['contract_execution_costs'] = $contract_execution_costs;
//        $accounting['total_contract_received'] = $accounting['before_vat']['product']
//            + $accounting['before_vat']['repair_service'] + $accounting['before_vat']['other_cost']
//            + $accounting['before_vat']['other_cost'] -  $accounting['redundancy_cost'];


//        if($accounting['discount_rate_before_vat'] <= 0) {
//            $accounting['total_contract_received'] = $accounting['total_contract_received'] - $accounting['extra']['total'] - $accounting['total_market_costs'];
//        } else {
//            $accounting['total_contract_received'] = $accounting['total_contract_received'] - $bonus_contract -  $accounting['additional_cost_contract'];
//        }



        return $accounting;
    }

    public function basicTable($index, $print_short)
    {

        $accounting = $this->caculate($this->accounting);
        $table = '<table style="width:100%">
                    <tbody>
                            ' . view('customercare.warranty_repair_contracts.accounting.print.basic-info', compact('accounting',
                'index', 'print_short'))->render() . '
                    </tbody>
                  </table>';

        return $table;
    }

    public function getDepartmentMainTable($index, $print_short)
    {
        $accounting = $this->caculate($this->accounting);

        $table = '<table style="width:100%">
                    <tbody>
                            ' . view('customercare.warranty_repair_contracts.accounting.print.department-main', compact('accounting',
                'index', 'print_short'))->render() . '
                    </tbody>
                  </table>';

        return $table;
    }

    public function getDepartmentSupportTable($index, $print_short)
    {
        $index = $index - 1;
        $accounting = $this->caculate($this->accounting);

        $departments = $accounting['departments_support'];

        $table = '';


        foreach ($departments as $department) {
            $index += 1;

            $table .= '<table style="width:100%">
                    <tbody>
                            ' . view('sale.support_accounting.firm.print.department-support', compact('accounting', 'department',
                    'index', 'print_short'))->render() . '
                    </tbody>
                  </table>';
        }

        return $table;
    }

    public function getBusinessResult($index, $print_short)
    {
        $accounting = $this->caculate($this->accounting);

        $table = '<table style="width:100%">
                    <tbody>
                            ' . view('customercare.warranty_repair_contracts.accounting.print.business-result', compact('accounting',
                'index', 'print_short'))->render() . '
                    </tbody>
                  </table>';

        return $table;
    }

    private function getTotalContractReceived ($accounting) {
        $value = $accounting['before_vat']['product'] + $accounting['before_vat']['repair'] +
        $accounting['before_vat']['other_cost'] - $accounting['extra']['total'] - $accounting['market_cost'] - $accounting['contingency_expense'];

        $value1 = $accounting['before_vat']['product'] + $accounting['before_vat']['repair'] +  $accounting['before_vat']['other_cost'] - $accounting['extra']['total']
             - $accounting['business_expense'] - $accounting['contingency_expense'];

        $total_contract_received = $accounting['remaining_quota'] <= 0 ? $value : $value1;

        return $total_contract_received;
    }

    private function getContractPerformanceBonus ($accounting) {
        $personal_income_tax = $accounting['tndn_percent_config'] / 100 * $accounting['contract_performance_bonus_before_vat'];

        $contract_performance_bonus = [
            'personal_income_tax' => $personal_income_tax,
            'after_vat' => $accounting['contract_performance_bonus_before_vat']- $personal_income_tax,
        ];

        return $contract_performance_bonus;
    }
}

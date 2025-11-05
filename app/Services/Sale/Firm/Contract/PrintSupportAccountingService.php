<?php

namespace App\Services\Sale\Firm\Contract;

use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;

class PrintSupportAccountingService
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

        $result['BANG_PHONG_HO_TRO'] = $this->getDepartmentSupportTable($indexTable['BANG_PHONG_HO_TRO'], $this->print_short);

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
        $service = new FirmSupportAccountingService();

        $base_commission_sale = $service->getBaseCommissionSale($this->contract->products, $this->contract->revenue_costs);


        if($accounting['discount_rate_before_vat'] > 0) {
            $cost_for_calculate = $accounting['extra']['total'] - $accounting['extra']['delivery_cost'] + $accounting['total_market_costs'] + $accounting['discount_rate_before_vat'];
        } else {
            $cost_for_calculate = $accounting['extra']['total'] - $accounting['extra']['delivery_cost'] + $accounting['total_market_costs'];
        }

        $redundancy_cost = @$accounting['redundancy_cost'] ? $accounting['redundancy_cost']: 0;

        $commission_sale = $base_commission_sale - $redundancy_cost + ($accounting['discount_rate_before_vat'] < 0 ? $accounting['discount_rate_before_vat'] : 0 );

        // Doanh số tính hoa hồng được hưởng
        if ($this->contract->created_at->format('Y-m-d') <= '2023-07-01') {
            $accounting['commission_sale'] = $accounting['net_price']['product'] + $accounting['net_price']['repair_service'];
            if ($accounting['discount_rate_before_vat'] >= 0 && $accounting['discount_rate_before_vat'] >= $accounting['redundancy_cost']) {
            } else {
                $accounting['commission_sale'] += $accounting['discount_rate_before_vat'] - $accounting['redundancy_cost'];
            }
        } else {
            $accounting['commission_sale'] = $service->getBaseCommissionSale($this->contract->products, $this->contract->revenue_costs) - $accounting['redundancy_cost'];
            if ($accounting['discount_rate_before_vat'] < 0) {
                $accounting['commission_sale'] += $accounting['discount_rate_before_vat'];
            }
        }

        $total = $accounting['price']['product'] + $accounting['price']['repair_service'];
        $percent = $total ? ($cost_for_calculate / $total * 100) : 0;
        $bonus_contract_before_vat = $cost_for_calculate;

        if($percent > $accounting['revenue_calculates_productivity_bonus']) {
            $bonus_contract_before_vat = $accounting['revenue_calculates_productivity_bonus'] * ($accounting['price']['product'] + $accounting['price']['repair_service']) / 100;
        }

        $accounting['bonus_contract_before_vat'] = $accounting['bonus_contract_before_vat'] ?? $bonus_contract_before_vat;
        $tndn_vat = $accounting['discount_tndn_percent'] * $accounting['bonus_contract_before_vat'] / 100;
        $bonus_contract = $accounting['bonus_contract_before_vat'] - $tndn_vat;
        $accounting['bonus_contract'] = $bonus_contract;
        $accounting['tndn_vat'] = $tndn_vat;
        $accounting['additional_cost_contract'] =  $cost_for_calculate - $accounting['bonus_contract_before_vat'];
        $total = $accounting['before_vat']['product'] + $accounting['before_vat']['repair_service'];
        $accounting['redundancy_cost_percent'] = $total ? $redundancy_cost / $total * 100 : 0;
        $accounting['redundancy_cost'] = $redundancy_cost;
        $total_contract_received = $accounting['before_vat']['product'] + $accounting['before_vat']['repair_service'] + $accounting['before_vat']['other_cost'] - $redundancy_cost;

        if($accounting['discount_rate_before_vat'] <= 0) {
            $total_contract_received = $total_contract_received - $accounting['extra']['total'] - $accounting['total_market_costs'];
        } else {
            $total_contract_received = $total_contract_received - $bonus_contract -  $accounting['additional_cost_contract'];
        }

        $accounting['total_contract_received'] = $total_contract_received;
        $commission_sale_percent = $accounting['department_main']['commission_sale_percent'];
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

        $accounting['department_main']['diff_employee_amount'] = $accounting['department_main']['diff_employee_percent'] * $accounting['bonus_contract'] / 100;
        $accounting['department_main']['diff_part_amount'] = $accounting['department_main']['diff_part_lead_percent'] * $accounting['bonus_contract'] / 100;
        $accounting['department_main']['diff_department_amount'] = $accounting['department_main']['diff_department_lead_percent'] * $accounting['bonus_contract'] / 100;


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


        foreach ($accounting['departments_support'] as $key_sp =>  $support) {
            $accounting['departments_support'][$key_sp]['month_part_lead_percent'] = !isset($support['month_part_lead_percent']) ?
            ($support['regulation']['diff_part_lead_percent'] || $support['regulation']['part_percent']) : $support['month_part_lead_percent'];

            $accounting['departments_support'][$key_sp]['month_employee_percent'] = !isset($support['month_employee_percent']) ?
                ($support['regulation']['diff_employee_percent'] || $support['regulation']['employee_percent']) : $support['month_employee_percent'];

            $accounting['departments_support'][$key_sp]['month_department_lead_percent'] = !isset($support['month_employee_percent']) ?
                ($support['regulation']['diff_department_lead_percent'] || $support['regulation']['department_percent']) : $support['month_department_lead_percent'];

            $accounting['departments_support'][$key_sp]['month_part_amount'] = $support['month_part_lead_percent'] * $support['month_amount'] / 100;
            $accounting['departments_support'][$key_sp]['month_department_amount'] = $support['month_department_lead_percent'] * $support['month_amount'] / 100;
            $accounting['departments_support'][$key_sp]['month_employee_amount'] = $support['month_employee_percent'] * $support['month_amount'] / 100;
        }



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
        $accounting['total_contract_received'] = $accounting['before_vat']['product']
            + $accounting['before_vat']['repair_service'] + $accounting['before_vat']['other_cost']
            + $accounting['before_vat']['other_cost'] -  $accounting['redundancy_cost'];


        if($accounting['discount_rate_before_vat'] <= 0) {
            $accounting['total_contract_received'] = $accounting['total_contract_received'] - $accounting['extra']['total'] - $accounting['total_market_costs'];
        } else {
            $accounting['total_contract_received'] = $accounting['total_contract_received'] - $bonus_contract -  $accounting['additional_cost_contract'];
        }


        return $accounting;
    }

    public function basicTable($index, $print_short)
    {
        $accounting = $this->caculate($this->accounting);

        $table = '<table style="width:100%">
                    <tbody>
                            ' . view('sale.support_accounting.firm.print.basic-info', compact('accounting',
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
                            ' . view('sale.support_accounting.firm.print.department-main', compact('accounting',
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
                            ' . view('sale.support_accounting.firm.print.business-result', compact('accounting',
                'index', 'print_short'))->render() . '
                    </tbody>
                  </table>';


        return $table;
    }
}

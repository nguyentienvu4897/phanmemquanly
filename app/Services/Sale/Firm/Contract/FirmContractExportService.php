<?php


namespace App\Services\Sale\Firm\Contract;

use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Work;
use App\Model\Sale\Customer;

class FirmContractExportService
{

    /**
     * Hạch toán doanh thu
     * @param $total_price
     * @param $vat_cost
     * @param $contract
     * @param $accounts
     * @param $group
     * @return void
     */
    protected function revenueAccounting($total_price, $vat_cost, $contract, &$accounts, &$group)
    {
        $group += 1;
        AccountDetail::createDataSaveDept($accounts, 1311, $total_price + $vat_cost, AccountDetail::TYPE_DEPT,
            [5111, 33311], [Customer::class => $contract->customer_id, 'group' => $group]);
        AccountDetail::createDataSaveDept($accounts, 5111, $total_price, AccountDetail::TYPE_HAS, [1311],
            [Employee::class => $contract->created_by, Work::class => 15, 'group' => $group]);
        AccountDetail::createDataSaveDept($accounts, 33311, $vat_cost, AccountDetail::TYPE_HAS, [1311],
            ['group' => $group]);
    }

    /**
     * Hạch toán giảm trừ doanh thu
     * @param $sale_invoice
     * @param $sale_invoice_vat
     * @param $contract
     * @param $accounts
     * @param $group
     * @return void
     */
    protected function revenueDeductionAccounting($sale_invoice, $sale_invoice_vat, $contract, &$accounts, &$group)
    {
        $group += 1;
        AccountDetail::createDataSaveDept($accounts, 5213, $sale_invoice,
            AccountDetail::TYPE_DEPT, [1311], [Employee::class => $contract->created_by, Work::class => 16, 'group' => $group]);
        AccountDetail::createDataSaveDept($accounts, 33311, $sale_invoice_vat,
            AccountDetail::TYPE_DEPT, [1311], ['group' => $group]);
        AccountDetail::createDataSaveDept($accounts, 1311, ($sale_invoice + $sale_invoice_vat),
            AccountDetail::TYPE_HAS, [5213, 33311], [Customer::class => $contract->customer_id, 'group' => $group]);
    }

    /**
     * Hạch toán thưởng thực hiện hợp đồng
     * @param $percent_export_without_delivery
     * @param $support_accounting
     * @param $contract
     * @param $accounts
     * @param $group
     * @return void
     */
    protected function bonusContractAccounting(
        $percent_export_without_delivery,
        $support_accounting,
        $contract,
        &$accounts,
        &$group
    ) {
        $amount = round($percent_export_without_delivery * $support_accounting->bonus_contract_before_vat);
        $department_main = $support_accounting->department_main;
        $created_by = $contract->created_by;
        $manager_part_accounted = [];
        foreach ($department_main->employees as $employee) {
            $manager_part = $employee->part->part_lead ?? null;
            if ($manager_part && !in_array($manager_part->id, $manager_part_accounted)) {
                $manager_part_accounted[] = $manager_part->id;
            }
            $group = $group + 1;
            $bonus_amount = round($amount * ($employee->commission_sale_percent / 100) * ($department_main->diff_employee_percent / 100));
            AccountDetail::createDataSaveDept($accounts, 5211, $bonus_amount,
                AccountDetail::TYPE_DEPT, [35241], [Employee::class => $created_by, 'employee_department_id' => $contract->department_id, 'group' => $group, Work::class => 12]);
            AccountDetail::createDataSaveDept($accounts, 35241, $bonus_amount,
                AccountDetail::TYPE_HAS, [5211],
                [Employee::class => $employee->employee_id, 'employee_department_id' => $department_main->department_root->id, Work::class => 12, 'group' => $group]);
        }
        // trưởng bộ phận
        foreach ($manager_part_accounted as $part_lead) {
            $group = $group + 1;
            $bonus_amount = round($amount * ($department_main->diff_part_lead_percent / 100));
            AccountDetail::createDataSaveDept($accounts, 5211, $bonus_amount,
                AccountDetail::TYPE_DEPT, [35241], [Employee::class => $created_by, 'employee_department_id' => $contract->department_id, 'group' => $group, Work::class => 12]);
            AccountDetail::createDataSaveDept($accounts, 35241, $bonus_amount,
                AccountDetail::TYPE_HAS, [5211],
                [Employee::class => $part_lead, 'employee_department_id' => $department_main->department_root->id, Work::class => 12, 'group' => $group]);
        }

        $department_lead = $department_main->department_root->department_lead ?? null;
        if (!$department_lead) {
            return [false, 'Chưa cấu hình trưởng phòng '.$department_main->department_root->name.'!'];
        }
        if ($department_lead) {
            $group = $group + 1;
            $bonus_amount = round($amount * ($department_main->diff_department_lead_percent / 100));
            AccountDetail::createDataSaveDept($accounts, 5211, $bonus_amount,
                AccountDetail::TYPE_DEPT, [35241], [Employee::class => $created_by, 'employee_department_id' => $contract->department_id, 'group' => $group, Work::class => 12]);
            AccountDetail::createDataSaveDept($accounts, 35241, $bonus_amount,
                AccountDetail::TYPE_HAS, [5211],
                [Employee::class => $department_lead->id, 'employee_department_id' => $department_main->department_root->id, Work::class => 12, 'group' => $group]);
        }
    }

    /**
     * Hạch toán thuế TNCN tạm tính
     * @param $percent_export_without_delivery
     * @param $support_accounting
     * @param $contract
     * @param $accounts
     * @param $group
     * @return void
     */
    protected function vatExtraCostAccounting(
        $percent_export_without_delivery,
        $support_accounting,
        $contract,
        &$accounts,
        &$group
    ) {
        $amount = round($percent_export_without_delivery * $support_accounting->tndn_vat);
        $group = $group + 1;
        $department_main = $support_accounting->department_main;
        $manager_part_accounted = [];
        foreach ($department_main->employees as $employee) {
            $manager_part = $employee->part->part_lead ?? null;
            if ($manager_part && !in_array($manager_part->id, $manager_part_accounted)) {
                $manager_part_accounted[] = $manager_part->id;
            }
            $group = $group + 1;
            $vat_amount = round($amount * ($employee->commission_sale_percent / 100) * ($department_main->diff_employee_percent / 100));
            AccountDetail::createDataSaveDept($accounts, 35241, $vat_amount,
                AccountDetail::TYPE_DEPT, [3335],
                [Employee::class => $employee->employee_id, 'employee_department_id' => $department_main->department_id, Work::class => 12, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 3335, $vat_amount,
                AccountDetail::TYPE_HAS, [35241],
                [Employee::class => $employee->employee_id, 'employee_department_id' => $department_main->department_id, Work::class => 12, 'group' => $group]);
        }
        // trưởng bộ phận
        foreach ($manager_part_accounted as $part_lead) {
            $group = $group + 1;
            $vat_amount = round($amount * ($department_main->diff_part_lead_percent / 100));
            AccountDetail::createDataSaveDept($accounts, 35241, $vat_amount,
                AccountDetail::TYPE_DEPT, [3335],
                [Employee::class => $part_lead, 'employee_department_id' => $department_main->department_id, Work::class => 12, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 3335, $vat_amount,
                AccountDetail::TYPE_HAS, [35241],
                [Employee::class => $part_lead, 'employee_department_id' => $department_main->department_id, Work::class => 12, 'group' => $group]);
        }

        $department_lead = $department_main->department_root->department_lead ?? null;
        if (!$department_lead) {
            return [false, 'Chưa cấu hình trưởng phòng '.$department_main->department_root->name.'!'];
        }
        if ($department_lead) {
            $group = $group + 1;
            $vat_amount = round($amount * ($department_main->diff_department_lead_percent / 100));
            AccountDetail::createDataSaveDept($accounts, 35241, $vat_amount,
                AccountDetail::TYPE_DEPT, [3335], [
                    Employee::class => $department_lead->id, 'employee_department_id' => $department_main->department_root->id, Work::class => 12, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 3335, $vat_amount,
                AccountDetail::TYPE_HAS, [35241],
                [Employee::class => $department_lead->id, 'employee_department_id' => $department_main->department_root->id, Work::class => 12, 'group' => $group]);
        }
    }

    /**
     * @param $percent_export
     * @param $support_accounting
     * @param $accounts
     * @param $group
     * @return void
     */
    protected function monthlyAndQuarterlyCommissionAccounting(
        $percent_export,
        $support_accounting,
        &$accounts,
        &$group
    ) {
        $firm_contract = $support_accounting->contractable;
        foreach ($support_accounting->departments as $department) {
            $department_main_company = $department->department_root->company_id;
            if ($department_main_company != $firm_contract->company_id) {
                continue;
            }
            // nhân viên
            $manager_part_accounted = [];
            foreach ($department->employees as $employee) {
                $manager_part = $employee->part->part_lead ?? null;
                if ($manager_part && !in_array($manager_part->id, $manager_part_accounted)) {
                    $manager_part_accounted[] = $manager_part->id;
                }
                // Hoa hồng tháng
                $group = $group + 1;
                $month_employee_amount = round($percent_export * $department->month_employee_amount * $employee->commission_sale_percent / 100);
                AccountDetail::createDataSaveDept($accounts, 6411, $month_employee_amount, AccountDetail::TYPE_DEPT,
                    [35241], ['group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 35241, $month_employee_amount, AccountDetail::TYPE_HAS,
                    [6411], [Employee::class => $employee->employee_id, 'employee_department_id' => $department->department_id, Work::class => 13, 'group' => $group]);

                // Hoa hồng quý
                $group = $group + 1;
                $after_settlement_employee_amount = round($percent_export * $department->after_settlement_employee_amount * $employee->commission_sale_percent / 100);
                AccountDetail::createDataSaveDept($accounts, 6411, $after_settlement_employee_amount,
                    AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 35241, $after_settlement_employee_amount,
                    AccountDetail::TYPE_HAS, [6411],
                    [Employee::class => $employee->employee_id, 'employee_department_id' => $department->department_id,  Work::class => 14, 'group' => $group]);
            }
            // trưởng bộ phận
            foreach ($manager_part_accounted as $part_lead) {
                $group = $group + 1;
                $month_part_lead_amount = round($percent_export * $department->month_part_lead_amount);
                // Hoa hồng tháng
                AccountDetail::createDataSaveDept($accounts, 6411, $month_part_lead_amount, AccountDetail::TYPE_DEPT,
                    [35241], ['group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 35241, $month_part_lead_amount, AccountDetail::TYPE_HAS,
                    [6411], [Employee::class => $part_lead, 'employee_department_id' => $department->department_id, Work::class => 13, 'group' => $group]);

                // Hoa hồng quý
                $group = $group + 1;
                $after_settlement_part_lead_amount = round($percent_export * $department->after_settlement_part_lead_amount);
                AccountDetail::createDataSaveDept($accounts, 6411, $after_settlement_part_lead_amount,
                    AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 35241, $after_settlement_part_lead_amount,
                    AccountDetail::TYPE_HAS, [6411],
                    [Employee::class => $part_lead, 'employee_department_id' => $department->department_id, Work::class => 14, 'group' => $group]);
            }

            // Trưởng phòng
            if ($department->is_main) {
                $department_root = $department->department_root;
            } else {
                $department_root = $department->objectable;
            }
            $manager_department = $department_root->department_lead ?? null;
            if (!$manager_department) {
                return [false, 'Chưa cấu hình trưởng phòng '.$department_root->name.'!'];
            }
            if ($manager_department) {
                $group = $group + 1;
                // Hoa hồng tháng
                $month_department_lead_amount = round($percent_export * $department->month_department_lead_amount);
                AccountDetail::createDataSaveDept($accounts, 6411, $month_department_lead_amount,
                    AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 35241, $month_department_lead_amount,
                    AccountDetail::TYPE_HAS, [6411],
                    [Employee::class => $manager_department->id, 'employee_department_id' => $department_root->id, Work::class => 13, 'group' => $group, 'employee_department_id' => $department_root->id]);
                $group = $group + 1;

                // Hoa hồng quý
                $after_settlement_department_lead_amount = round($percent_export * $department->after_settlement_department_lead_amount);
                AccountDetail::createDataSaveDept($accounts, 6411, $after_settlement_department_lead_amount,
                    AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 35241, $after_settlement_department_lead_amount,
                    AccountDetail::TYPE_HAS, [6411],
                    [Employee::class => $manager_department->id, 'employee_department_id' => $department_root->id, Work::class => 14, 'group' => $group, 'employee_department_id' => $department_root->id]);
            }
        }
    }

    /**
     * @param $percent_export_without_cost
     * @param $support_accounting
     * @param $accounts
     * @param $group
     * @return void
     */
    protected function riskFundAccounting($percent_export_without_cost, $support_accounting, &$accounts, &$group)
    {
        // Quỹ quản lý rủi ro phòng
        $firm_contract = $support_accounting->contractable;
        foreach ($support_accounting->departments as $department) {
            $department_main_company = $department->department_root->company_id;
            if ($department_main_company != $firm_contract->company_id) {
                continue;
            }
            $risk_fund_amount = round($percent_export_without_cost * $department->risk_fund_amount);
            $group = $group + 1;
            AccountDetail::createDataSaveDept($accounts, 6411, $risk_fund_amount, AccountDetail::TYPE_DEPT, [35241],
                ['group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 35241, $risk_fund_amount, AccountDetail::TYPE_HAS, [6411],
                [$department->objectable_type => $department->objectable_id, Work::class => 6, 'group' => $group]);
        }
    }
}

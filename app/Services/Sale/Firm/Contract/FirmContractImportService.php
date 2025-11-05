<?php


namespace App\Services\Sale\Firm\Contract;

use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Work;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use App\Product;
use Illuminate\Support\Facades\Log;

class FirmContractImportService
{

    /**
     * @param $product_import
     * @param $contract
     * @param $accounts
     * @param $group
     * @param bool $not_paying_bill
     * @return void
     */
    protected function revenueAccounting($product_import, $contract, &$accounts, &$group, bool $not_paying_bill = false)
    {
        $group += 1;
        AccountDetail::createDataSaveDept($accounts, 5212, $product_import->sum_amount_after_extra,
            AccountDetail::TYPE_DEPT, [1311], [Employee::class => $contract->created_by, 'group' => $group, Work::class => 17]);
        if (!$not_paying_bill) {
            AccountDetail::createDataSaveDept($accounts, 33311, $product_import->sum_amount_after_extra_vat,
                AccountDetail::TYPE_DEPT, [1311], ['group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 1311, $product_import->sum_amount_after_extra_after_vat,
                AccountDetail::TYPE_HAS, [5212, 33311], [Customer::class => $contract->customer_id, 'group' => $group]);
        } else {
            AccountDetail::createDataSaveDept($accounts, 1311, $product_import->sum_amount_after_extra,
                AccountDetail::TYPE_HAS, [5212], [Customer::class => $contract->customer_id, 'group' => $group]);
        }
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
            $group += 1;
            $bonus_amount = round($amount * ($employee->commission_sale_percent / 100) * ($department_main->diff_employee_percent / 100));
            AccountDetail::createDataSaveDept($accounts, 35241, $bonus_amount,
                AccountDetail::TYPE_DEPT, [5211],
                [Employee::class => $employee->employee_id, Work::class => 12, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 5211, $bonus_amount,
                AccountDetail::TYPE_HAS, [35241], [Employee::class => $created_by, 'group' => $group]);
        }
        // trưởng bộ phận
        foreach ($manager_part_accounted as $part_lead) {
            $group += 1;
            $bonus_amount = round($amount * ($department_main->diff_part_lead_percent / 100));
            AccountDetail::createDataSaveDept($accounts, 35241, $bonus_amount,
                AccountDetail::TYPE_DEPT, [5211],
                [Employee::class => $part_lead, Work::class => 12, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 5211, $bonus_amount,
                AccountDetail::TYPE_HAS, [35241], [Employee::class => $created_by, 'group' => $group]);
        }

        $department_lead = $department_main->department_root->department_lead ?? null;
        if (!$department_lead) {
            return [false, 'Chưa cấu hình trưởng phòng '.$department_main->department_root->name.'!'];
        }
        if ($department_lead) {
            $group += 1;
            $bonus_amount = round($amount * ($department_main->diff_department_lead_percent / 100));
            AccountDetail::createDataSaveDept($accounts, 35241, $bonus_amount,
                AccountDetail::TYPE_DEPT, [5211],
                [Employee::class => $department_lead->id, Work::class => 12, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 5211, $bonus_amount,
                AccountDetail::TYPE_HAS, [35241], [Employee::class => $created_by, 'group' => $group]);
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
        $department_main = $support_accounting->department_main;
        $manager_part_accounted = [];
        foreach ($department_main->employees as $employee) {
            $manager_part = $employee->part->part_lead ?? null;
            if ($manager_part && !in_array($manager_part->id, $manager_part_accounted)) {
                $manager_part_accounted[] = $manager_part->id;
            }
            $group += 1;
            $vat_amount = round($amount * ($employee->commission_sale_percent / 100) * ($department_main->diff_employee_percent / 100));
            AccountDetail::createDataSaveDept($accounts, 3335, $vat_amount,
                AccountDetail::TYPE_DEPT, [35241],
                [Employee::class => $employee->employee_id, Work::class => 12, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 35241, $vat_amount,
                AccountDetail::TYPE_HAS, [3335],
                [Employee::class => $employee->employee_id, Work::class => 12, 'group' => $group]);
        }
        // trưởng bộ phận
        foreach ($manager_part_accounted as $part_lead) {
            $group += 1;
            $vat_amount = round($amount * ($department_main->diff_part_lead_percent / 100));
            AccountDetail::createDataSaveDept($accounts, 3335, $vat_amount,
                AccountDetail::TYPE_DEPT, [35241],
                [Employee::class => $part_lead, Work::class => 12, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 35241, $vat_amount,
                AccountDetail::TYPE_HAS, [3335],
                [Employee::class => $part_lead, Work::class => 12, 'group' => $group]);
        }

        $department_lead = $department_main->department_root->department_lead ?? null;
        if (!$department_lead) {
            return [false, 'Chưa cấu hình trưởng phòng '.$department_main->department_root->name.'!'];
        }
        if ($department_lead) {
            $group += 1;
            $vat_amount = round($amount * ($department_main->diff_department_lead_percent / 100));
            AccountDetail::createDataSaveDept($accounts, 3335, $vat_amount,
                AccountDetail::TYPE_DEPT, [35241],
                [Employee::class => $department_lead->id, Work::class => 12, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 35241, $vat_amount,
                AccountDetail::TYPE_HAS, [3335],
                [Employee::class => $department_lead->id, Work::class => 12, 'group' => $group]);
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
                AccountDetail::createDataSaveDept($accounts, 35241, $month_employee_amount,
                    AccountDetail::TYPE_DEPT,
                    [6411], [Employee::class => $employee->employee_id, Work::class => 13, 'group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 6411, $month_employee_amount, AccountDetail::TYPE_HAS,
                    [35241], ['group' => $group]);

                // Hoa hồng quý
                $group = $group + 1;
                $after_settlement_employee_amount = round($percent_export * $department->after_settlement_employee_amount * $employee->commission_sale_percent / 100);
                AccountDetail::createDataSaveDept($accounts, 35241, $after_settlement_employee_amount,
                    AccountDetail::TYPE_DEPT, [6411],
                    [Employee::class => $employee->employee_id, Work::class => 14, 'group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 6411, $after_settlement_employee_amount,
                    AccountDetail::TYPE_HAS, [35241], ['group' => $group]);
            }
            // trưởng bộ phận
            foreach ($manager_part_accounted as $part_lear) {
                $group = $group + 1;
                $month_part_lead_amount = round($percent_export * $department->month_part_lead_amount);
                // Hoa hồng tháng
                AccountDetail::createDataSaveDept($accounts, 35241, $month_part_lead_amount,
                    AccountDetail::TYPE_DEPT,
                    [6411], [Employee::class => $part_lear, Work::class => 13, 'group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 6411, $month_part_lead_amount, AccountDetail::TYPE_HAS,
                    [35241], ['group' => $group]);

                // Hoa hồng quý
                $group = $group + 1;
                $after_settlement_part_lead_amount = round($percent_export * $department->after_settlement_part_lead_amount);
                AccountDetail::createDataSaveDept($accounts, 35241, $after_settlement_part_lead_amount,
                    AccountDetail::TYPE_DEPT, [6411],
                    [Employee::class => $part_lear, Work::class => 14, 'group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 6411, $after_settlement_part_lead_amount,
                    AccountDetail::TYPE_HAS, [35241], ['group' => $group]);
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
                AccountDetail::createDataSaveDept($accounts, 35241, $month_department_lead_amount,
                    AccountDetail::TYPE_DEPT, [6411],
                    [Employee::class => $manager_department->id, Work::class => 13, 'group' => $group, 'employee_department_id' => $department_root->id]);
                AccountDetail::createDataSaveDept($accounts, 6411, $month_department_lead_amount,
                    AccountDetail::TYPE_HAS, [35241], ['group' => $group]);
                $group = $group + 1;

                // Hoa hồng quý
                $after_settlement_department_lead_amount = round($percent_export * $department->after_settlement_department_lead_amount);
                AccountDetail::createDataSaveDept($accounts, 35241, $after_settlement_department_lead_amount,
                    AccountDetail::TYPE_DEPT, [6411],
                    [Employee::class => $manager_department->id, Work::class => 14, 'group' => $group, 'employee_department_id' => $department_root->id]);
                AccountDetail::createDataSaveDept($accounts, 6411, $after_settlement_department_lead_amount,
                    AccountDetail::TYPE_HAS, [35241], ['group' => $group]);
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
        $firm_contract = $support_accounting->contractable;
        foreach ($support_accounting->departments as $department) {
            $department_main_company = $department->department_root->company_id;
            if ($department_main_company != $firm_contract->company_id) {
                continue;
            }
            $risk_fund_amount = round($percent_export_without_cost * $department->risk_fund_amount);
            $group = $group + 1;
            AccountDetail::createDataSaveDept($accounts, 35241, $risk_fund_amount, AccountDetail::TYPE_DEPT, [6411],
                [$department->objectable_type => $department->objectable_id, Work::class => 6, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 6411, $risk_fund_amount, AccountDetail::TYPE_HAS, [35241],
                ['group' => $group]);
        }
    }

    /**
     * @param $product_import
     * @param $accounts
     * @param $group
     * @return void
     */
    protected function inlandCostAccounting($product_import, &$accounts, &$group)
    {
        $new_inland_costs = [];
        foreach ($product_import->inland_costs as $item_inland_cost) {
            if (!isset($new_inland_costs[$item_inland_cost->supplier_id])) {
                $new_inland_costs[$item_inland_cost->supplier_id] = [
                    'value_before_vat' => $item_inland_cost['value_before_vat'],
                    'vat_cost' => $item_inland_cost['value_before_vat'] * $item_inland_cost['vat_percent'] / 100,
                ];
            } else {
                $new_inland_costs[$item_inland_cost->supplier_id]['value_before_vat'] += $item_inland_cost->value_before_vat;
                $new_inland_costs[$item_inland_cost->supplier_id]['vat_cost'] += $item_inland_cost->value_before_vat * $item_inland_cost->vat_percent / 100;
            }
        }

        foreach ($new_inland_costs as $supplier_id => $inland_cost) {
            $group = $group + 1;
            $sum_qty = 0;
            foreach ($product_import->products as $product) {
                $sum_qty += $product->qty;
            }
            foreach ($product_import->products as $product) {
                $rate_allocate = $product->inland_allocation / $product_import->sum_inland_cost_after_vat;
                $rate_allocate_price = $product_import->sum_amount ? $product->supplier_price * $product->qty / $product_import->sum_amount : 0;
                if ($rate_allocate == $rate_allocate_price) {
                    $allocation = $product_import->sum_amount ? $product->supplier_price * $product->qty / $product_import->sum_amount * $inland_cost['value_before_vat'] : 0;
                } else {
                    $allocation = $product->qty / $sum_qty * $inland_cost['value_before_vat'];
                }
                AccountDetail::createDataSaveDept($accounts, 1562, $allocation, AccountDetail::TYPE_DEPT, [3311],
                    [Product::class => $product->product_id, 'group' => $group]);
            }
            AccountDetail::createDataSaveDept($accounts, 1331, $inland_cost['vat_cost'], AccountDetail::TYPE_DEPT,
                [3311], ['group' => $group]);
            $value_after_vat = $inland_cost['value_before_vat'] + $inland_cost['vat_cost'];
            AccountDetail::createDataSaveDept($accounts, 3311, $value_after_vat, AccountDetail::TYPE_HAS, [1562, 1331],
                [Supplier::class => $supplier_id ?? null, 'group' => $group]);
        }

        foreach ($product_import->products as $product) {
            $group = $group + 1;
            AccountDetail::createDataSaveDept($accounts, 1561, $product->inland_allocation, AccountDetail::TYPE_DEPT,
                [1562], [Product::class => $product->product_id, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 1562, $product->inland_allocation, AccountDetail::TYPE_HAS,
                [1562], [Product::class => $product->product_id, 'group' => $group]);
        }
    }

}

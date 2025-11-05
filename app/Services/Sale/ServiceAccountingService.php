<?php

namespace App\Services\Sale;


use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Work;
use App\Model\Sale\Customer;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceAccounting;
use App\Model\Sale\ServiceAccountingCost;
use App\Model\Sale\ServiceAccountingItem;
use App\Model\Sale\SupportAccounting;

class ServiceAccountingService
{
    /**
     * @return array
     */
    public static function getDataCreateDept($service_accounting)
    {
        $contract = $service_accounting->contractable;
        $support_accounting = $contract->support_accounting;

        if (!$support_accounting) {
            return [true, []];
        }

        // Giá trị HĐ trước thuế (Hàng hoá, gói dịch vụ, dịch vụ sửa chữa)
        $before_vat = $support_accounting->before_vat_total - $support_accounting->before_vat_other_cost - $support_accounting->before_vat_delivery_cost;
        //	Giá trị HĐ trước thuế (Bao gồm cả chi phí và vận chuyển)
        $before_vat_total = $support_accounting->before_vat_total;

        $items = $service_accounting->items;
        $costs = $service_accounting->costs;
        $total_price = 0;
        $sale_invoice = 0;

        foreach ($items as $item) {
            $total_price += ($item->qty * ($item->price + ($item->value_extra ?: 0)));
            $sale_invoice += $item->value_discount * $item->qty;
        }

        foreach ($costs as $cost) {
            $total_price += ($cost->price + $cost->value_extra);
            $sale_invoice += $cost->value_discount;
        }

        if ($service_accounting->contractable_type == ProjectContract::class && count($costs) == 1 && $costs[0]['name'] === 'Chi phí vận chuyển') {
            $vat_percent = $contract->delivery_vat_percent;
        } else {
            $vat_percent = $contract->vat_percent;
        }

        $vat_cost = $total_price * $vat_percent / 100;
        $accounts = [];
        $group = 1;
        // hạch toán doanh thu
        AccountDetail::createDataSaveDept($accounts, 1311, $total_price + $vat_cost, AccountDetail::TYPE_DEPT,
            [5113, 33311], [Customer::class => $contract->customer_id, 'group' => $group]);
        AccountDetail::createDataSaveDept($accounts, 5113, $total_price, AccountDetail::TYPE_HAS, [1311], ['group' => $group]);
        AccountDetail::createDataSaveDept($accounts, 33311, $vat_cost, AccountDetail::TYPE_HAS, [1311], ['group' => $group]);

        // Hạch toán giảm trừ doanh thu
        $group += 1;
        AccountDetail::createDataSaveDept($accounts, 5213, $sale_invoice, AccountDetail::TYPE_DEPT,  [1311], ['group' => $group]);
        AccountDetail::createDataSaveDept($accounts, 33311, $sale_invoice * $vat_percent / 100, AccountDetail::TYPE_DEPT,  [1311], ['group' => $group]);
        AccountDetail::createDataSaveDept($accounts, 1311, $sale_invoice + ($sale_invoice * $vat_percent / 100), AccountDetail::TYPE_HAS, [5213, 33311], [Customer::class => $contract->customer_id, 'group' => $group]);

        // Hạch toán giá vốn
        $group += 1;
        $total_cost_price = 0;
        $cost_accounts = [];
        foreach ($items as $item) {
            $cost_price = $item->qty * $item->cost_price;
            $total_cost_price += $cost_price;
            AccountDetail::createDataSaveDept($cost_accounts, 1541, $cost_price, AccountDetail::TYPE_HAS, [632],
                [ServiceAccountingItem::class => $item->id, 'group' => $group]);
        }

        foreach ($costs as $cost) {
            $cost_price = $cost->price * $cost->coefficient_cost_price / 100;
            $total_cost_price += $cost_price;
            AccountDetail::createDataSaveDept($cost_accounts, 1541, $cost_price, AccountDetail::TYPE_HAS, [632],
                [ServiceAccountingCost::class => $cost->id, 'group' => $group]);
        }
        AccountDetail::createDataSaveDept($accounts, 632, $total_cost_price, AccountDetail::TYPE_DEPT, [1541], ['group' => $group]);
        array_push($accounts, ...$cost_accounts);

        $after_sale = $total_price - $sale_invoice;
        // tính tỉ lệ xuất dịch vụ trên tổng giá trị HD trước thuế  không bao gồm chi phí và vận chuyển
        $rate_export_not_cost = $before_vat ? $after_sale / $before_vat : 0;

        // tính tỉ lệ xuất dịch vụ trên tổng giá trị HD trước thuế
        $rate_export = $before_vat_total ? $after_sale / $before_vat_total : 0;

        if ($service_accounting->type == ServiceAccounting::DICH_VU) {
            // Hạch toán hoa hồng khách hàng
            $group += 1;
            $amount = $rate_export_not_cost * $support_accounting->commission_cost;
            AccountDetail::createDataSaveDept($accounts, 5211, $amount, AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_HAS, [5211],
                [Customer::class => $contract->customer_id, Work::class => 1, 'group' => $group]);
        }

        // Hạch toán Doanh số vượt trội
        $group += 1;
        $extra_total = $rate_export * $support_accounting->extra_total;;
        AccountDetail::createDataSaveDept($accounts, 5211, $extra_total, AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
        AccountDetail::createDataSaveDept($accounts, 35241, $extra_total, AccountDetail::TYPE_HAS, [5211], [Customer::class => $contract->customer_id, Work::class => 2, 'group' => $group]);

        // Hạch toán thuế Doanh số vượt trội
        $group += 1;
        $extra_vat_cost = $extra_total * $support_accounting->vat_extra_cost_percent / 100;
        AccountDetail::createDataSaveDept($accounts, 35241, $extra_vat_cost, AccountDetail::TYPE_DEPT, [3334], [Customer::class => $contract->customer_id, Work::class => 2, 'group' => $group]);
        AccountDetail::createDataSaveDept($accounts, 3334, $extra_vat_cost, AccountDetail::TYPE_HAS, [35241], ['group' => $group]);

        // Hạch toán hoa hồng phải khấu trừ phần Doanh số vượt trội
        $group = $group + 1;
        $commission_cost_reduce = $rate_export * $support_accounting->commission_cost_reduce;
        AccountDetail::createDataSaveDept($accounts, 35241, $commission_cost_reduce, AccountDetail::TYPE_DEPT, [35241], [Customer::class => $contract->customer_id, Work::class => 1, 'group' => $group]);
        AccountDetail::createDataSaveDept($accounts, 35241, $commission_cost_reduce, AccountDetail::TYPE_HAS, [35241], [Customer::class => $contract->customer_id, Work::class => 2, 'group' => $group]);

        // Hạch toán chênh lệch (Phòng thực hiện)
        $department_main = $support_accounting->department_main;
        if (intval($support_accounting->employee_get_before_tndn) > 0) {
            $employee_get_before_tndn = $support_accounting->employee_get_before_tndn;
            // Nhân viên
            foreach ($department_main->employees as $employee) {
                $group += 1;
                $diff_employee_amount = $rate_export * $employee_get_before_tndn * ($department_main->diff_employee_percent / 100) * ($employee->commission_sale_percent / 100);
                AccountDetail::createDataSaveDept($accounts, 5211, $diff_employee_amount, AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 35241, $diff_employee_amount, AccountDetail::TYPE_HAS, [5211], [Employee::class => $employee->employee_id, Work::class => 3, 'group' => $group]);
                $tndn_tax = $diff_employee_amount * $support_accounting->tndn_tax / 100;
                AccountDetail::createDataSaveDept($accounts, 35241, $tndn_tax, AccountDetail::TYPE_DEPT, [3334], [Employee::class => $employee->employee_id, Work::class => 3, 'group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 3334, $tndn_tax, AccountDetail::TYPE_HAS, [35241], ['group' => $group]);
            }
            // trưởng bộ phận
            foreach ($department_main->employees as $employee) {
                $manager_part = $employee->part->part_lead ?? null;
                if ($manager_part) {
                    $group += 1;
                    $diff_part_lead_amount = $rate_export * $employee_get_before_tndn * ($department_main->diff_part_lead_percent / 100) * ($employee->commission_sale_percent / 100);
                    AccountDetail::createDataSaveDept($accounts, 5211, $diff_part_lead_amount, AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
                    AccountDetail::createDataSaveDept($accounts, 35241, $diff_part_lead_amount, AccountDetail::TYPE_HAS, [5211], [Employee::class => $manager_part->id, Work::class => 3, 'group' => $group]);
                    $tndn_tax = $diff_part_lead_amount * $support_accounting->tndn_tax / 100;
                    AccountDetail::createDataSaveDept($accounts, 35241, $tndn_tax, AccountDetail::TYPE_DEPT, [3334], [Employee::class => $manager_part->id, Work::class => 3, 'group' => $group]);
                    AccountDetail::createDataSaveDept($accounts, 3334, $tndn_tax, AccountDetail::TYPE_HAS, [35241], ['group' => $group]);
                }
            }

            // trưởng phòng
            $manager_department = $department_main->department_root->department_lead ?? null;
            if (!$manager_department) {
                return [false, 'Chưa cấu hình trưởng phòng!'];
            }
            $group += 1;
            $diff_department_lead_amount = $rate_export * $employee_get_before_tndn * ($department_main->diff_department_lead_percent / 100);
            AccountDetail::createDataSaveDept($accounts, 5211, $diff_department_lead_amount, AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 35241, $diff_department_lead_amount, AccountDetail::TYPE_HAS, [5211], [Employee::class => $manager_department->id, Work::class => 3, 'group' => $group]);
            $tndn_tax = $diff_department_lead_amount * $support_accounting->tndn_tax / 100;
            AccountDetail::createDataSaveDept($accounts, 35241, $tndn_tax, AccountDetail::TYPE_DEPT, [3334], [Employee::class => $manager_department->id, Work::class => 3, 'group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 3334, $tndn_tax, AccountDetail::TYPE_HAS, [35241], ['group' => $group]);

        }

        if ($service_accounting->type == 1) {
            // Hạch toán hoa hồng
            foreach ($support_accounting->departments as $department) {
                if ($department->is_main) {
                    $department_root = $department->department_root;
                } else {
                    $department_root = $department->objectable;
                }

                $manager_department = $department_root->department_lead ?? null;
                if (!$manager_department) {
                    return [false, 'Chưa cấu hình trưởng phòng!'];
                }
                // phần trăm đặt cọc xuất hàng
                $deposit_percent = $department_root->company->deposit_percent;
                $month_type = $department->month_type;

                // tổng có 1311 phiếu thu, phiếu kế toán, phiếu báo có
                $sum_has = SupportAccounting::sumHasAccount(1311, $contract->id, get_class($contract) , $contract->customer_id);

                if (($month_type == 1 && $sum_has >= ($deposit_percent * $contract->payed_cost / 100)) || ($month_type == 2 && $sum_has >= $contract->payed_cost)) {
                    $account_number = 3351;
                } else {
                    $account_number = 35241;
                }

                // Nhân viên
                foreach ($department->employees as $employee) {
                    $group += 1;
                    $month_employee_amount = $rate_export_not_cost * $department->month_employee_amount * ($employee->commission_sale_percent / 100);
                    // hạch toán hoa hông cho nv kinh doanh theo tháng
                    AccountDetail::createDataSaveDept($accounts, 6411, $month_employee_amount, AccountDetail::TYPE_DEPT, [$account_number], ['group' => $group]);
                    AccountDetail::createDataSaveDept($accounts, $account_number, $month_employee_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $employee->employee_id, Work::class => 4, 'group' => $group]);
                    // hạch toán hoa hồng cho nv kinh doanh sau quyết toán
                    $after_settlement_employee_amount = $rate_export_not_cost * $department->after_settlement_employee_amount * ($employee->commission_sale_percent / 100);
                    AccountDetail::createDataSaveDept($accounts, 6411, $after_settlement_employee_amount, AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
                    AccountDetail::createDataSaveDept($accounts, 35241, $after_settlement_employee_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $employee->employee_id, Work::class => 5, 'group' => $group]);
                }

                // Trưởng bộ phận
                foreach ($department->employees as $employee) {
                    $manager_part = $employee->part->part_lead ?? null;
                    if ($manager_part) {
                        $group += 1;
                        $month_employee_amount = $rate_export_not_cost * $department->month_part_lead_amount * ($employee->commission_sale_percent / 100);
                        // hạch toán hoa hông theo tháng
                        AccountDetail::createDataSaveDept($accounts, 6411, $month_employee_amount, AccountDetail::TYPE_DEPT, [$account_number], ['group' => $group]);
                        AccountDetail::createDataSaveDept($accounts, $account_number, $month_employee_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $manager_part->id, Work::class => 4, 'group' => $group]);
                        // hạch toán hoa hồng sau quyết toán
                        $after_settlement_employee_amount = $rate_export_not_cost * $department->after_settlement_part_lead_amount * ($employee->commission_sale_percent / 100);
                        AccountDetail::createDataSaveDept($accounts, 6411, $after_settlement_employee_amount, AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
                        AccountDetail::createDataSaveDept($accounts, 35241, $after_settlement_employee_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $manager_part->id, Work::class => 5, 'group' => $group]);
                    }
                }
                // Trưởng phòng
                $group += 1;
                // hạch toán hoa hông theo tháng
                $month_department_lead_amount = $rate_export_not_cost * $department->month_department_lead_amount;
                AccountDetail::createDataSaveDept($accounts, 6411, $month_department_lead_amount, AccountDetail::TYPE_DEPT, [$account_number], ['group' => $group]);
                AccountDetail::createDataSaveDept($accounts, $account_number, $month_department_lead_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $manager_department->id, Work::class => 4, 'group' => $group]);
                // hạch toán hoa hồng sau quyết toán
                $after_settlement_department_lead_amount = $rate_export_not_cost * $department->after_settlement_department_lead_amount;
                AccountDetail::createDataSaveDept($accounts, 6411, $after_settlement_department_lead_amount, AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 35241, $after_settlement_department_lead_amount, AccountDetail::TYPE_HAS, [6411], [Employee::class => $manager_department->id, Work::class => 5, 'group' => $group]);
            }

            // hạch toán Thưởng NVKD
            $market_development_cost = $rate_export_not_cost * $support_accounting->market_development_cost;
            $group = $group + 1;
            AccountDetail::createDataSaveDept($accounts, 5211, $market_development_cost, AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
            AccountDetail::createDataSaveDept($accounts, 35241, $market_development_cost, AccountDetail::TYPE_HAS, [5211], [Customer::class => $contract->customer_id,  Work::class => 8, 'group' => $group]);

            // hạch toán quỹ quản lý rủi ro phòng
            foreach ($support_accounting->departments as $department) {
                $risk_fund_amount = $rate_export_not_cost * $department->risk_fund_amount;
                $group = $group + 1;
                AccountDetail::createDataSaveDept($accounts, 6411, $risk_fund_amount, AccountDetail::TYPE_DEPT, [35241], ['group' => $group]);
                AccountDetail::createDataSaveDept($accounts, 35241, $risk_fund_amount, AccountDetail::TYPE_HAS, [6411], [$department->objectable_type => $department->objectable_id,  Work::class => 6, 'group' => $group]);
            }
        }

        return [true, $accounts];
    }
}

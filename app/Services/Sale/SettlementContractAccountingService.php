<?php

namespace App\Services\Sale;


use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Work;
use App\Model\Common\Department;
use App\Model\Sale\Customer;
use App\Model\Sale\SettlementContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;

class SettlementContractAccountingService
{
    /**
     * @param $settlement_contract
     * @param $export_detail
     * @param $settlement_detail
     * @param $annex_detail
     * @param $support_accounting
     * @param $customer_id
     * @param $product_export
     * @param $borrow_sell
     * @param $tndn_extra
     * @param $tndn_extra_option
     * @return void
     */
    public static function handle(
        $settlement_contract,
        $export_detail,
        $annex_detail,
        $settlement_detail,
        $support_accounting,
        $customer_id,
        $product_export,
        $borrow_sell,
        $tndn_extra,
        $tndn_extra_option
    )
    {
        $accounts = [];
        $group = 1;
        // Hạch toán hoa hồng khách hàng
        SettlementContractAccountingService::commissionCost($accounts, $export_detail, $annex_detail,
            $settlement_detail, $support_accounting, $customer_id, $group);
        // Hạch toán Doanh số vượt trội
        SettlementContractAccountingService::customerExtraCost($accounts, $export_detail, $annex_detail,
            $settlement_detail, $support_accounting, $customer_id, $group);

        // Hạch toán Thưởng NVKD
        SettlementContractAccountingService::marketDevelopmentCost($accounts, $export_detail, $annex_detail,
            $settlement_detail, $support_accounting, $customer_id, $group);

        // Hạch toán chênh lệch NVKD
        $diff_amount = $export_detail->employee_get_before_tndn - $support_accounting->employee_get_before_tndn + $annex_detail->employee_get_before_tndn;
        SettlementContractAccountingService::diffAccounting($accounts, $export_detail->department_main, $annex_detail->department_main,
            $settlement_detail->department_main, $support_accounting->department_main,
            $support_accounting->tndn_tax, $diff_amount, $group);

        // Hạch toán hoa hồng tháng
        SettlementContractAccountingService::commissionAccounting($accounts, $settlement_contract, $export_detail,
            $annex_detail, $settlement_detail,
            $support_accounting, $product_export, $borrow_sell, $group);

        // Hạch toán hoa hồng qúy
        SettlementContractAccountingService::afterSettlement($accounts, $export_detail->departments,
            $annex_detail->departments, $settlement_detail->departments, $support_accounting->departments, $group);

        // Hạch toán tiền lãi (Nếu có) : Chỉ hạch toán khi có duy nhất 1 phòng tham gia Hợp đồng
        if ($settlement_contract->calculate_interest && $settlement_contract->amount_interest && count($settlement_detail->departments) == 1) {
            $department_main = $settlement_detail->department_main;
            SettlementContractAccountingService::amountInterest($accounts, $department_main,
                $department_main->employees,
                $settlement_contract->amount_interest, $group);
        }

        // Hạch toán quỹ rủi ro
        SettlementContractAccountingService::riskFundAmount($accounts, $export_detail->departments,
            $annex_detail->departments, $support_accounting->departments, $group);

        // Hạch toán nhập trả lại
        SettlementContractAccountingService::importSellReturn($settlement_contract, $product_export, $borrow_sell,
            $support_accounting->departments,
            $settlement_detail->departments, $accounts, $group);

        // Hạch toán thuế TNDN có chênh lệch âm
        $diff_tndn = $export_detail->tndn - $support_accounting->tndn + $annex_detail->tndn;
        if ($settlement_detail->employee_get_before_tndn <= 0 && $diff_tndn < 0) {
            SettlementContractAccountingService::tndn($accounts, abs($diff_tndn), $settlement_detail->department_main, $group);
        }

        // Hạch toán thuế TNDN có thu thêm
        if ($tndn_extra && $tndn_extra_option) {
            SettlementContractAccountingService::tndnExtra($accounts, $tndn_extra, $tndn_extra_option, $customer_id, $settlement_detail->department_main, $group);
        }

        // Nếu thuế TNDN có chênh lệch dương
        if ($diff_tndn > 0) {
            SettlementContractAccountingService::tndnOther($accounts, abs($diff_tndn), $settlement_detail->department_main, $group);
        }

        if ($product_export || $borrow_sell) {
            $billable_id = $product_export ? $product_export->id : $borrow_sell->id;
            $billable_type = get_class($product_export ?: $borrow_sell);
            foreach ($accounts as $key => $account) {
                $accounts[$key]['billable_id'] = $billable_id;
                $accounts[$key]['billable_type'] = $billable_type;
            }
        }
        AccountDetail::saveAccountDetail($accounts, $settlement_contract->id, SettlementContract::class,
            $settlement_contract->contractable_id, $settlement_contract->contractable_type);
    }


    /**
     * Hạch toán hoa hồng khách hàng
     * @param $accounts
     * @param $export_detail
     * @param $annex_detail
     * @param $settlement_detail
     * @param $support_accounting
     * @param $customer_id
     * @param $group
     * @return void
     */
    public static function commissionCost(
        &$accounts,
        $export_detail,
        $annex_detail,
        $settlement_detail,
        $support_accounting,
        $customer_id,
        &$group
    )
    {
        $amount = $settlement_detail->commission_cost - $settlement_detail->commission_cost_reduce;
        $note = "$group. Hạch toán hoa hồng khách hàng - chuyển số dư từ 35241 sang 3351";
        AccountDetail::createDataSaveDept($accounts, 35241, abs($amount), AccountDetail::TYPE_DEPT, [3351],
            [Customer::class => $customer_id, Work::class => 1, 'group' => $group], "$note");
        AccountDetail::createDataSaveDept($accounts, 3351, abs($amount), AccountDetail::TYPE_HAS, [35241],
            [Customer::class => $customer_id, Work::class => 1, 'group' => $group], $note);

        if (($amount = $export_detail->commission_cost - $support_accounting->commission_cost + $annex_detail->commission_cost) < 0) {
            $note = "$group. Hạch toán hoa hồng khách hàng (-)";
            AccountDetail::createDataSaveDept($accounts, 35241, abs($amount), AccountDetail::TYPE_DEPT, [5211],
                [Customer::class => $customer_id, Work::class => 1, 'group' => $group], "$note");
            AccountDetail::createDataSaveDept($accounts, 5211, abs($amount), AccountDetail::TYPE_HAS, [35241],
                ['group' => $group], $note);
        }
        $group += 1;
    }

    /**
     * Hạch toán Doanh số vượt trội
     * @param $accounts
     * @param $export_detail
     * @param $annex_detail
     * @param $settlement_detail
     * @param $support_accounting
     * @param $customer_id
     * @param $group
     * @return void
     */
    public static function customerExtraCost(
        &$accounts,
        $export_detail,
        $annex_detail,
        $settlement_detail,
        $support_accounting,
        $customer_id,
        &$group
    )
    {
        $note = "$group. Hạch toán Doanh số vượt trội (+)";
        $amount = $settlement_detail->extra_total - $settlement_detail->vat_extra_cost + $settlement_detail->commission_cost_reduce;
        // Chuyển số dư từ TK 35241 sang 5211 - Lấy dữ liệu cột chênh lệch
        AccountDetail::createDataSaveDept($accounts, 35241, abs($amount), AccountDetail::TYPE_DEPT, [3351],
            [Customer::class => $customer_id, Work::class => 2, 'group' => $group], $note);
        AccountDetail::createDataSaveDept($accounts, 3351, abs($amount), AccountDetail::TYPE_HAS, [35241],
            [Customer::class => $customer_id, Work::class => 2, 'group' => $group], $note);

        if (($amount = $export_detail->extra_total - $support_accounting->extra_total + $annex_detail->extra_total) < 0) {
            $note = "$group. Hạch toán Doanh số vượt trội (-)";
            AccountDetail::createDataSaveDept($accounts, 35241, abs($amount), AccountDetail::TYPE_DEPT, [5211],
                [Customer::class => $customer_id, Work::class => 2, 'group' => $group], $note);
            AccountDetail::createDataSaveDept($accounts, 5211, abs($amount), AccountDetail::TYPE_HAS, [35241],
                ['group' => $group], $note);

            $amount = $export_detail->vat_extra_cost - $support_accounting->vat_extra_cost + $annex_detail->vat_extra_cost;
            AccountDetail::createDataSaveDept($accounts, 3334, abs($amount), AccountDetail::TYPE_DEPT, [35241],
                ['group' => $group], $note);
            AccountDetail::createDataSaveDept($accounts, 35241, abs($amount), AccountDetail::TYPE_HAS, [3334],
                [Customer::class => $customer_id, Work::class => 2, 'group' => $group], $note);

            $amount = $export_detail->commission_cost_reduce - $support_accounting->commission_cost_reduce + $annex_detail->commission_cost_reduce;
            AccountDetail::createDataSaveDept($accounts, 35241, abs($amount), AccountDetail::TYPE_DEPT, [35241],
                [Customer::class => $customer_id, Work::class => 2, 'group' => $group], $note);
            AccountDetail::createDataSaveDept($accounts, 35241, abs($amount), AccountDetail::TYPE_HAS, [35241],
                [Customer::class => $customer_id, Work::class => 1, 'group' => $group], $note);
        }
        $group += 1;
    }

    /**
     * Hạch toán Thưởng NVKD
     * @param $accounts
     * @param $export_detail
     * @param $annex_detail
     * @param $settlement_detail
     * @param $support_accounting
     * @param $customer_id
     * @param $group
     * @return void
     */
    public static function marketDevelopmentCost(
        &$accounts,
        $export_detail,
        $annex_detail,
        $settlement_detail,
        $support_accounting,
        $customer_id,
        &$group
    )
    {
        $note = "$group. Hạch toán Thưởng NVKD (+)";
        $amount = $settlement_detail->market_development_cost;
        AccountDetail::createDataSaveDept($accounts, 35241, abs($amount), AccountDetail::TYPE_DEPT, [3351],
            [Customer::class => $customer_id, Work::class => 8, 'group' => $group], $note);
        AccountDetail::createDataSaveDept($accounts, 3351, abs($amount), AccountDetail::TYPE_HAS, [35241],
            [Customer::class => $customer_id, Work::class => 8, 'group' => $group], $note);

        if (($amount = $export_detail->market_development_cost - $support_accounting->market_development_cost + $annex_detail->market_development_cost) < 0) {
            $note = "$group. Hạch toán Thưởng NVKD (-)";
            AccountDetail::createDataSaveDept($accounts, 35241, abs($amount), AccountDetail::TYPE_DEPT, [5211],
                [Customer::class => $customer_id, Work::class => 8, 'group' => $group], $note);
            AccountDetail::createDataSaveDept($accounts, 5211, abs($amount), AccountDetail::TYPE_HAS, [35241],
                ['group' => $group], $note);
        }
        $group += 1;
    }

    /**
     * Hạch toán chênh lệch NVKD
     * @param $accounts
     * @param $export_department
     * @param $annex_detail
     * @param $settlement_department
     * @param $support_accounting_department
     * @param $tndn_tax
     * @param $diff_amount
     * @param $group
     * @return void
     */
    public static function diffAccounting(
        &$accounts,
        $export_department,
        $annex_detail,
        $settlement_department,
        $support_accounting_department,
        $tndn_tax,
        $diff_amount,
        &$group
    )
    {
        $department_main_employees = $export_department->employees;
        $note = "$group. Hạch toán chênh lệch NVKD (+)";
        // chênh lệch nhân viên
        foreach ($department_main_employees as $employee) {
            $amount = $settlement_department->diff_employee_amount * $employee['commission_sale_percent'] / 100;
            AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                [Employee::class => $employee['employee_id'], Work::class => 3, 'group' => $group], $note);
            AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                [Employee::class => $employee['employee_id'], Work::class => 3, 'group' => $group], $note);
        }
        // chênh lệch trưởng bộ phần
        foreach ($department_main_employees as $employee) {
            $part_lead_id = $employee->part->part_lead_id ?? null;;
            if ($part_lead_id) {
                $amount = $settlement_department->diff_part_lead_amount * $employee['commission_sale_percent'] / 100;
                AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                    [Employee::class => $part_lead_id, Work::class => 3, 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                    [Employee::class => $part_lead_id, Work::class => 3, 'group' => $group], $note);
            }
        }

        // chênh lệch trưởng phòng
        $manager_department = $settlement_department->department_root->department_lead ?? null;
        if ($manager_department) {
            $amount = $settlement_department->diff_department_lead_amount;
            AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                [Employee::class => $manager_department->id, Work::class => 3, 'group' => $group], $note);
            AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                [Employee::class => $manager_department->id, Work::class => 3, 'group' => $group], $note);
        }

        if (($export_department->diff - $support_accounting_department->diff + $annex_detail->diff) < 0) {
            $note = "$group. Hạch toán chênh lệch NVKD (-)";
            $diff_employee_amount = abs($export_department->diff_employee_percent * $diff_amount / 100);
            foreach ($department_main_employees as $employee) {
                $amount = $diff_employee_amount * $employee['commission_sale_percent'] / 100;
                AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [5211],
                    [Employee::class => $employee['employee_id'], Work::class => 3, 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 5211, $amount, AccountDetail::TYPE_HAS, [35241],
                    ['group' => $group], $note);

                $amount = $amount * $tndn_tax / 100;
                AccountDetail::createDataSaveDept($accounts, 3334, $amount, AccountDetail::TYPE_DEPT, [35241],
                    ['group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_HAS, [3334],
                    [Employee::class => $employee['employee_id'], Work::class => 3, 'group' => $group], $note);
            }

            // chênh lệch trưởng bộ phần
            $diff_part_amount = abs($export_department->diff_part_lead_percent * $diff_amount / 100);
            foreach ($department_main_employees as $employee) {
                $part_lead_id = $employee->part->part_lead_id ?? null;
                if ($part_lead_id) {
                    $amount = $diff_part_amount * $employee['commission_sale_percent'] / 100;
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [5211],
                        [Employee::class => $part_lead_id, Work::class => 3, 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 5211, $amount, AccountDetail::TYPE_HAS, [35241],
                        ['group' => $group], $note);

                    $amount = $amount * $tndn_tax / 100;
                    AccountDetail::createDataSaveDept($accounts, 3334, $amount, AccountDetail::TYPE_DEPT, [35241],
                        ['group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_HAS, [3334],
                        [Employee::class => $part_lead_id, Work::class => 3, 'group' => $group], $note);
                }
            }

            // chênh lệch trưởng phòng
            $manager_department = $export_department->department_root->department_lead ?? null;
            if ($manager_department) {
                $amount = abs($export_department->diff_department_lead_percent * $diff_amount / 100);
                AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [5211],
                    [Employee::class => $manager_department->id, Work::class => 3, 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 5211, $amount, AccountDetail::TYPE_HAS, [35241],
                    ['group' => $group], $note);

                $amount = $amount * $tndn_tax / 100;
                AccountDetail::createDataSaveDept($accounts, 3334, $amount, AccountDetail::TYPE_DEPT, [35241],
                    ['group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_HAS, [3334],
                    [Employee::class => $manager_department->id, Work::class => 3, 'group' => $group], $note);
            }
        }
        $group += 1;
    }

    /**
     * Hạch toán hoa hồng tháng
     * @param $accounts
     * @param $settlement_contract
     * @param $export_detail
     * @param $annex_detail
     * @param $settlement_detail
     * @param $support_accounting
     * @param $product_export
     * @param $borrow_sell
     * @param $group
     * @return void
     */
    public static function commissionAccounting(
        &$accounts,
        $settlement_contract,
        $export_detail,
        $annex_detail,
        $settlement_detail,
        $support_accounting,
        $product_export,
        $borrow_sell,
        &$group
    )
    {
        // TH theo dự toán hoa hồng tháng là 0%
        if (!floatval($support_accounting->departments[0]->month_percent)) {
            foreach ($settlement_detail->departments as $department) {
                $note = "$group. Hạch toán hoa hồng tháng - TH theo dự toán hoa hồng tháng là 0%";
                // nhân viên
                foreach ($department->employees as $e) {
                    $amount = $department->month_employee_amount * $e['commission_sale_percent'] / 100;
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [3351],
                        ['group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [6411],
                        [Employee::class => $e['employee_id'], Work::class => 4, 'group' => $group], $note);
                }

                // trưởng bộ phận
                foreach ($department->employees as $e) {
                    $manager_part = $e->employee->info->part->part_lead ?? null;
                    if ($manager_part) {
                        $amount = $department->month_part_lead_amount * $e['commission_sale_percent'] / 100;
                        AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [3351],
                            ['group' => $group], $note);
                        AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [6411],
                            [Employee::class => $manager_part->id, Work::class => 4, 'group' => $group], $note);
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $amount = $department->month_department_lead_amount;
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [3351],
                        ['group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [6411],
                        [Employee::class => $manager_department->id, Work::class => 4, 'group' => $group], $note);
                }
            }
        } else {
            // TH theo dự toán hoa hồng tháng là != 0%
            $sum3351 = self::getAmountAccountingToAccountNumber($settlement_contract, 117, $product_export, $borrow_sell);
            $sum35241 = self::getAmountAccountingToAccountNumber($settlement_contract, 148, $product_export, $borrow_sell);

            if (!intval($sum3351) && intval($sum35241)) {
                self::commissionAccountingCase1($accounts, $export_detail->departments, $annex_detail->departments,
                    $settlement_detail->departments, $support_accounting->departments, $group);
            } elseif (intval($sum3351) && !intval($sum35241)) {
                self::commissionAccountingCase2($accounts, $export_detail->departments, $annex_detail->departments,
                    $support_accounting->departments, $group);
            } else {
                $total_month_amount = 0;
                $total_month_amount_support = 0;
                $total_month_amount_export = 0;
                $total_month_amount_annex = 0;
                foreach ($settlement_detail->departments as $k => $department) {
                    $total_month_amount += ($department->month_employee_amount + $department->month_part_lead_amount + $department->month_department_lead_amount);
                    $total_month_amount_support += ($support_accounting->departments[$k]->month_employee_amount + $support_accounting->departments[$k]->month_part_lead_amount + $support_accounting->departments[$k]->month_department_lead_amount);
                    $total_month_amount_export += ($export_detail->departments[$k]->month_employee_amount + $export_detail->departments[$k]->month_part_lead_amount + $export_detail->departments[$k]->month_department_lead_amount);
                    $total_month_amount_annex += ($annex_detail->departments[$k]->month_employee_amount + $annex_detail->departments[$k]->month_part_lead_amount + $annex_detail->departments[$k]->month_department_lead_amount);
                }
                $diff_amount = $total_month_amount_export - $total_month_amount_support + $total_month_amount_annex;
                if ($sum3351 < $total_month_amount) {
                    self::commissionAccountingCase3($accounts, $export_detail->departments, $diff_amount, $sum35241, $group);
                } elseif ($sum3351 > $total_month_amount) {
                    self::commissionAccountingCase4($accounts, $export_detail->departments, $diff_amount, $sum35241, $group);
                }

            }
        }
        $group += 1;
    }

    /**
     * @param $settlement_contract
     * @param $account_id
     * @param $product_export
     * @param $borrow_sell
     * @param int $work_id
     * @param int $type
     * @param null $department_id
     * @param bool $is_import_return
     * @return int|mixed
     */
    public static function getAmountAccountingToAccountNumber(
        $settlement_contract,
        $account_id,
        $product_export,
        $borrow_sell,
        $work_id = 4,
        $type = 2,
        $department_id = null,
        $is_import_return = false
    )
    {
        $sum_query = AccountDetail::query()
            ->where([
                "contractable_id" => $settlement_contract->contractable_id,
                "contractable_type" => $settlement_contract->contractable_type,
                'account_id' => $account_id,
                'work_id' => $work_id,
                'type' => $type
            ]);
        if ($is_import_return) {
            $sum_query->where('invoiceable_type', ProductImport::class);
        }
        if ($product_export) {
            $sum_query->where(function ($query) use ($product_export) {
                $query->orWhere(function ($q) use ($product_export) {
                    $q->where([
                        "invoiceable_id" => $product_export->id,
                        "invoiceable_type" => ProductExport::class
                    ]);
                })->orWhere(function ($q) use ($product_export) {
                    $q->where([
                        "billable_id" => $product_export->id,
                        "billable_type" => ProductExport::class
                    ]);
                });
            });
        } elseif ($borrow_sell) {
            $sum_query->where(function ($query) use ($borrow_sell) {
                $query->orWhere(function ($q) use ($borrow_sell) {
                    $q->where([
                        "invoiceable_id" => $borrow_sell->id,
                        "invoiceable_type" => BorrowSell::class
                    ]);
                })->orWhere(function ($q) use ($borrow_sell) {
                    $q->where([
                        "billable_id" => $borrow_sell->id,
                        "billable_type" => BorrowSell::class
                    ]);
                });
            });
        }

        if ($department_id) {
            $sum_query->where('department_id', $department_id);
        }

        return $sum_query->sum('money_value_exchange');
    }

    /**
     * TH1: Toàn bộ hoa hồng tháng chưa được hạch toán sang TK 3351
     * @param $accounts
     * @param $export_departments
     * @param $annex_departments
     * @param $settlement_departments
     * @param $support_accounting_departments
     * @param $group
     * @return void
     */
    public static function commissionAccountingCase1(
        &$accounts,
        $export_departments,
        $annex_departments,
        $settlement_departments,
        $support_accounting_departments,
        $group
    )
    {
        foreach ($settlement_departments as $k => $department) {
            $month_amount = $export_departments[$k]->month_percent * $export_departments[$k]->commission_sale / 100;
            $sp_month_amount = $support_accounting_departments[$k]->month_percent * $support_accounting_departments[$k]->commission_sale / 100;
            $annex_month_amount = $annex_departments[$k]->month_percent * $annex_departments[$k]->commission_sale / 100;
            $diff_amount = $month_amount - $sp_month_amount + $annex_month_amount;

            $note = "$group. Hạch toán hoa hồng tháng - TH1 (+)";
            // nhân viên
            foreach ($department->employees as $e) {
                $amount = $department->month_employee_amount * $e['commission_sale_percent'] / 100;
                AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                    [Employee::class => $e['employee_id'], Work::class => 4, 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                    [Employee::class => $e['employee_id'], Work::class => 4, 'group' => $group], $note);
            }
            // trưởng bộ phận
            foreach ($department->employees as $e) {
                $manager_part = $e->employee->info->part->part_lead ?? null;
                if ($manager_part) {
                    $amount = $department->month_part_lead_amount * $e['commission_sale_percent'] / 100;
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                        [Employee::class => $manager_part->id, Work::class => 4, 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                        [Employee::class => $manager_part->id, Work::class => 4, 'group' => $group], $note);
                }
            }

            // trưởng phòng
            $manager_department = self::getManagerDepartment($department);
            if ($manager_department) {
                $amount = $department->month_department_lead_amount;
                AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                    [Employee::class => $manager_department->id, Work::class => 4, 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                    [Employee::class => $manager_department->id, Work::class => 4, 'group' => $group], $note);
            }

            if ($diff_amount < 0) {
                $note = "$group. Hạch toán hoa hồng tháng - TH1 (-)";
                // nhân viên
                $diff_employee_amount = abs($export_departments[$k]->month_employee_amount - $support_accounting_departments[$k]->month_employee_amount + $annex_departments[$k]->month_employee_amount);
                foreach ($department->employees as $e) {
                    $amount = $diff_employee_amount * $e['commission_sale_percent'] / 100;
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $e['employee_id'], Work::class => 4, 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [35241],
                        ['group' => $group], $note);
                }
                // trưởng bộ phận
                $diff_part_amount = abs($export_departments[$k]->month_part_lead_amount - $support_accounting_departments[$k]->month_part_lead_amount + $annex_departments[$k]->month_part_lead_amount);
                foreach ($department->employees as $e) {
                    $manager_part = $e->employee->info->part->part_lead ?? null;
                    if ($manager_part) {
                        $amount = $diff_part_amount * $e['commission_sale_percent'] / 100;
                        AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                            [Employee::class => $manager_part->id, Work::class => 4, 'group' => $group], $note);
                        AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [35241],
                            ['group' => $group], $note);
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $amount = abs($export_departments[$k]->month_department_lead_amount - $support_accounting_departments[$k]->month_department_lead_amount + $annex_departments[$k]->month_department_lead_amount);
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $manager_department->id, Work::class => 4, 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [35241],
                        ['group' => $group], $note);
                }
            }
        }
    }

    /**
     * TH2: Toàn bộ hoa hồng tháng đã hạch toán sang TK 3351
     * @param $accounts
     * @param $export_departments
     * @param $annex_departments
     * @param $support_accounting_departments
     * @param $group
     * @return void
     */
    public static function commissionAccountingCase2(
        &$accounts,
        $export_departments,
        $annex_departments,
        $support_accounting_departments,
        $group
    )
    {
        foreach ($export_departments as $k => $department) {
            $month_amount = $department->month_percent * $department->commission_sale / 100;
            $sp_month_amount = $support_accounting_departments[$k]->month_percent * $support_accounting_departments[$k]->commission_sale / 100;
            $annex_month_amount = $annex_departments[$k]->month_percent * $annex_departments[$k]->commission_sale / 100;
            $diff_amount = $month_amount - $sp_month_amount + $annex_month_amount;
            if ($diff_amount < 0) {
                $note = "$group. Hạch toán hoa hồng tháng - TH2";
                // nhân viên
                $diff_employee_amount = abs($department->month_employee_amount - $support_accounting_departments[$k]->month_employee_amount);
                foreach ($department->employees as $e) {
                    $amount = $diff_employee_amount * $e['commission_sale_percent'] / 100;
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $e['employee_id'], Work::class => 4, 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [3351],
                        ['group' => $group], $note);
                }
                // trưởng bộ phận
                $diff_part_amount = abs($department->month_part_lead_amount - $support_accounting_departments[$k]->month_part_lead_amount);
                foreach ($department->employees as $e) {
                    $manager_part = $e->employee->info->part->part_lead ?? null;
                    if ($manager_part) {
                        $amount = $diff_part_amount * $e['commission_sale_percent'] / 100;
                        AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [6411],
                            [Employee::class => $manager_part->id, Work::class => 4, 'group' => $group], $note);
                        AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [3351],
                            ['group' => $group], $note);
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $amount = abs($department->month_department_lead_amount - $support_accounting_departments[$k]->month_department_lead_amount);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $manager_department->id, Work::class => 4, 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [3351],
                        ['group' => $group], $note);
                }
            }
        }
    }

    /**
     * @param $accounts
     * @param $export_departments
     * @param $diff_amount_total
     * @param $sum35241
     * @param $group
     * @return void
     */
    public static function commissionAccountingCase3(
        &$accounts,
        $export_departments,
        $diff_amount_total,
        $sum35241,
        $group
    )
    {
        foreach ($export_departments as $department) {
            $diff_amount = $sum35241 - abs($diff_amount_total);
            $note = "$group. Hạch toán hoa hồng tháng - TH3 (+)";
            // nhân viên
            foreach ($department->employees as $e) {
                $amount = $diff_amount * ($department->commission_sale_percent / 100) * ($department->month_employee_percent / 100) * ($e['commission_sale_percent'] / 100);
                // Dự phòng phải trả
                AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                    [Employee::class => $e['employee_id'], Work::class => 4, 'group' => $group], $note);

                // Chi phí phải trả
                AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                    [Employee::class => $e['employee_id'], Work::class => 4, 'group' => $group], $note);
            }
            // trưởng bộ phận
            foreach ($department->employees as $e) {
                $manager_part = $e->employee->info->part->part_lead ?? null;
                if ($manager_part) {
                    $amount = $diff_amount * ($department->commission_sale_percent / 100) * ($department->month_part_lead_percent / 100) * ($e['commission_sale_percent'] / 100);
                    // Dự phòng phải trả
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                        [Employee::class => $manager_part->id, Work::class => 4, 'group' => $group], $note);

                    // Chi phí phải trả
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                        [Employee::class => $manager_part->id, Work::class => 4, 'group' => $group], $note);
                }
            }
            // trưởng phòng
            $manager_department = self::getManagerDepartment($department);
            if ($manager_department) {
                $amount = $diff_amount * ($department->commission_sale_percent / 100) * ($department->month_department_lead_percent / 100);
                // Dự phòng phải trả
                AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                    [Employee::class => $manager_department->id, Work::class => 4, 'group' => $group], $note);

                // Chi phí phải trả
                AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                    [Employee::class => $manager_department->id, Work::class => 4, 'group' => $group], $note);
            }
        }

        if ($diff_amount_total < 0) {
            $total = 0;
            $note = "$group. Hạch toán hoa hồng tháng - TH3 (-)";
            foreach ($export_departments as $department) {
                $diff_amount = abs($diff_amount_total);
                foreach ($department->employees as $e) {
                    $rate = ($department->commission_sale_percent / 100) * ($department->month_employee_percent / 100) * ($e['commission_sale_percent'] / 100);
                    $amount = $diff_amount * $rate;
                    $total += $amount;
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $e['employee_id'], Work::class => 4, 'group' => $group], $note);
                }

                // trưởng bộ phận
                foreach ($department->employees as $e) {
                    $manager_part = $e->employee->info->part->part_lead ?? null;
                    if ($manager_part) {
                        $rate = ($department->commission_sale_percent / 100) * ($department->month_part_lead_percent / 100) * ($e['commission_sale_percent'] / 100);
                        $amount = $diff_amount * $rate;
                        $total += $amount;
                        // Chi phí phải trả
                        AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                            [Employee::class => $manager_part->id, Work::class => 4, 'group' => $group], $note);
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $rate = ($department->commission_sale_percent / 100) * ($department->month_department_lead_percent / 100);
                    $amount = $diff_amount * $rate;
                    $total += $amount;
                    // Chi phí phải trả
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $manager_department->id, Work::class => 4, 'group' => $group], $note);
                }
            }
            // Chi phí nhân viên
            AccountDetail::createDataSaveDept($accounts, 6411, $total, AccountDetail::TYPE_HAS, [35241],
                ['group' => $group], $note);
        }
    }

    /**
     * @param $accounts
     * @param $export_departments
     * @param $diff_amount_total
     * @param $sum35241
     * @param $group
     * @return void
     */
    public static function commissionAccountingCase4(
        &$accounts,
        $export_departments,
        $diff_amount_total,
        $sum35241,
        $group
    )
    {
        foreach ($export_departments as $department) {
            if ($diff_amount_total < 0) {
                $note = "$group. Hạch toán hoa hồng tháng (TH4)";
                $diff_amount = abs($diff_amount_total);
                // nhân viên
                foreach ($department->employees as $e) {
                    $total = 0;
                    $rate = ($department->commission_sale_percent / 100) * ($department->month_employee_percent / 100) * ($e['commission_sale_percent'] / 100);
                    // Dự phòng phải trả
                    $amount = $sum35241 * $rate;
                    $total += $amount;
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $e['employee_id'], Work::class => 4, 'group' => $group], $note);

                    // Chi phí phải trả
                    $amount = ($diff_amount - $sum35241) * $rate;
                    $total += $amount;
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $e['employee_id'], Work::class => 4, 'group' => $group], $note);

                    // Chi phí nhân viên
                    AccountDetail::createDataSaveDept($accounts, 6411, $total, AccountDetail::TYPE_HAS, [35241, 3351],
                        ['group' => $group], $note);
                }

                // trưởng bộ phận
                foreach ($department->employees as $e) {
                    $manager_part = $e->employee->info->part->part_lead ?? null;
                    if ($manager_part) {
                        $total = 0;
                        $rate = ($department->commission_sale_percent / 100) * ($department->month_part_lead_percent / 100) * ($e['commission_sale_percent'] / 100);
                        // Dự phòng phải trả
                        $amount = $sum35241 * $rate;
                        $total += $amount;
                        AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                            [Employee::class => $manager_part->id, Work::class => 4, 'group' => $group], $note);

                        // Chi phí phải trả
                        $amount = ($diff_amount - $sum35241) * $rate;
                        $total += $amount;
                        AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [6411],
                            [Employee::class => $manager_part->id, Work::class => 4, 'group' => $group], $note);

                        // Chi phí nhân viên
                        AccountDetail::createDataSaveDept($accounts, 6411, $total, AccountDetail::TYPE_HAS, [35241, 3351],
                            ['group' => $group], $note);
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $total = 0;
                    $rate = ($department->commission_sale_percent / 100) * ($department->month_department_lead_percent / 100);
                    // Dự phòng phải trả
                    $amount = $sum35241 * $rate;
                    $total += $amount;
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $manager_department->id, Work::class => 4, 'group' => $group], $note);

                    // Chi phí phải trả
                    $amount = ($diff_amount - $sum35241) * $rate;
                    $total += $amount;
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $manager_department->id, Work::class => 4, 'group' => $group], $note);

                    // Chi phí nhân viên
                    AccountDetail::createDataSaveDept($accounts, 6411, $total, AccountDetail::TYPE_HAS, [35241, 3351],
                        ['group' => $group], $note);
                }
            }
        }
    }

    /**
     * Hạch toán hoa hồng quý
     * @param $accounts
     * @param $export_departments
     * @param $annex_departments
     * @param $settlement_departments
     * @param $support_accounting_departments
     * @param $group
     * @return void
     */
    public static function afterSettlement(
        &$accounts,
        $export_departments,
        $annex_departments,
        $settlement_departments,
        $support_accounting_departments,
        &$group
    )
    {
        foreach ($export_departments as $k => $department) {
            if (!floatval($support_accounting_departments[$k]->after_commission_percent)) {
                $note = "$group. Hạch toán hoa hồng quý - theo dự toán % hoa hồng quý là 0%";
                // nhân viên
                $after_settlement_employee_amount = $settlement_departments[$k]->after_settlement_employee_amount;
                foreach ($department->employees as $e) {
                    $amount = $after_settlement_employee_amount * $e['commission_sale_percent'] / 100;
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [3351],
                        ['group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [6411],
                        [Employee::class => $e['employee_id'], Work::class => 5, 'group' => $group], $note);
                }
                // trưởng bộ phận
                $after_settlement_part_lead_amount = $settlement_departments[$k]->after_settlement_part_lead_amount;
                foreach ($department->employees as $e) {
                    $manager_part = $e->employee->info->part->part_lead ?? null;
                    if ($manager_part) {
                        $amount = $after_settlement_part_lead_amount * $e['commission_sale_percent'] / 100;
                        AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [3351],
                            ['group' => $group], $note);
                        AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [6411],
                            [Employee::class => $manager_part->id, Work::class => 5, 'group' => $group], $note);
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $amount = $settlement_departments[$k]->after_settlement_department_lead_amount;
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [3351],
                        ['group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [6411],
                        [Employee::class => $manager_department->id, Work::class => 5, 'group' => $group], $note);
                }
            } else {
                $note = "$group. Hạch toán hoa hồng quý (+)";
                // nhân viên
                $after_settlement_employee_amount = $settlement_departments[$k]->after_settlement_employee_amount;
                foreach ($department->employees as $e) {
                    $amount = $after_settlement_employee_amount * $e['commission_sale_percent'] / 100;
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                        [Employee::class => $e['employee_id'], Work::class => 5, 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                        [Employee::class => $e['employee_id'], Work::class => 5, 'group' => $group], $note);
                }
                // trưởng bộ phận
                $after_settlement_part_lead_amount = $settlement_departments[$k]->after_settlement_part_lead_amount;
                foreach ($department->employees as $e) {
                    $manager_part = $e->employee->info->part->part_lead ?? null;
                    if ($manager_part) {
                        $amount = $after_settlement_part_lead_amount * $e['commission_sale_percent'] / 100;
                        AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                            [Employee::class => $manager_part->id, Work::class => 5, 'group' => $group], $note);
                        AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                            [Employee::class => $manager_part->id, Work::class => 5, 'group' => $group], $note);
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $amount = $settlement_departments[$k]->after_settlement_department_lead_amount;
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                        [Employee::class => $manager_department->id, Work::class => 5, 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                        [Employee::class => $manager_department->id, Work::class => 5, 'group' => $group], $note);
                }
            }
        }

        foreach ($export_departments as $k => $department) {
            $settlement_amount = $department->after_commission_percent * $department->commission_sale / 100;
            $support_amount = $support_accounting_departments[$k]->after_commission_percent * $support_accounting_departments[$k]->commission_sale / 100;
            $annex_amount = $annex_departments[$k]->after_commission_percent * $annex_departments[$k]->commission_sale / 100;

            if ($settlement_amount - $support_amount + $annex_amount < 0) {
                $note = "$group. Hạch toán hoa hồng quý (-)";
                // nhân viên
                $diff_employee_amount = abs($department->after_settlement_employee_amount - $support_accounting_departments[$k]->after_settlement_employee_amount + $annex_departments[$k]->after_settlement_employee_amount);
                foreach ($department->employees as $e) {
                    $amount = $diff_employee_amount * $e['commission_sale_percent'] / 100;
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $e['employee_id'], Work::class => 5, 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [35241],
                        ['group' => $group], $note);
                }
                // trưởng bộ phận
                $diff_part_amount = abs($department->after_settlement_part_lead_amount - $support_accounting_departments[$k]->after_settlement_part_lead_amount + $annex_departments[$k]->after_settlement_part_lead_amount);
                foreach ($department->employees as $e) {
                    $manager_part = $e->employee->info->part->part_lead ?? null;
                    if ($manager_part) {
                        $amount = $diff_part_amount * $e['commission_sale_percent'] / 100;
                        AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                            [Employee::class => $manager_part->id, Work::class => 5, 'group' => $group], $note);
                        AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [35241],
                            ['group' => $group], $note);
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $amount = abs($department->after_settlement_department_lead_amount - $support_accounting_departments[$k]->after_settlement_department_lead_amount + $annex_departments[$k]->after_settlement_department_lead_amount);
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $manager_department->id, Work::class => 5, 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [35241],
                        ['group' => $group], $note);
                }
            }
        }
        $group += 1;
    }

    /**
     * Hạch toán tiền lãi
     * @param $accounts
     * @param $department_main
     * @param $employees
     * @param $amount_interest
     * @param $group
     * @return void
     */
    public static function amountInterest(&$accounts, $department_main, $employees, $amount_interest, &$group)
    {
        $note = "$group. Hạch toán tiền lãi";
        // nhân viên
        foreach ($employees as $employee) {
            $amount = $amount_interest * $department_main->diff_employee_percent / 100 * $employee['commission_sale_percent'] / 100;
            AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [515],
                [Employee::class => $employee['employee_id'], Work::class => 5, 'group' => $group], $note);
        }
        // trưởng bộ phận
        foreach ($employees as $employee) {
            $manager_part = $e->employee->info->part->part_lead ?? null;
            if ($manager_part) {
                $amount = $amount_interest * $department_main->diff_part_lead_percent / 100 * $employee['commission_sale_percent'] / 100;
                AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [515],
                    [Employee::class => $employee['employee_id'], Work::class => 5, 'group' => $group], $note);
            }
        }

        // trưởng phòng
        $manager_department = self::getManagerDepartment($department_main);
        if ($manager_department) {
            $amount = abs($amount_interest * $department_main->diff_department_lead_percent / 100);
            AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [515],
                [Employee::class => $manager_department->id, Work::class => 5, 'group' => $group], $note);
        }

        AccountDetail::createDataSaveDept($accounts, 515, $amount_interest,
            AccountDetail::TYPE_HAS, [3351], ['group' => $group], $note);
        $group += 1;
    }

    /**
     * Hạch toán quỹ rủi ro
     * @param $accounts
     * @param $export_departments
     * @param $annex_departments
     * @param $support_accounting_departments
     * @param $group
     * @return void
     */
    public static function riskFundAmount(&$accounts, $export_departments, $annex_departments, $support_accounting_departments, &$group)
    {
        $note = "$group. Hạch toán quỹ rủi ro";
        $run = false;
        foreach ($export_departments as $k => $department) {
            $diff_amount = $department->risk_fund_amount - $support_accounting_departments[$k]->risk_fund_amount + $annex_departments[$k]->risk_fund_amount;
            if ($diff_amount < 0) {
                $run = true;
                AccountDetail::createDataSaveDept($accounts, 35241, abs($diff_amount), AccountDetail::TYPE_DEPT, [6411],
                    [
                        Department::class => $department->department_id ?: $department->objectable_id,
                        Work::class => 6,
                        'group' => $group
                    ], $note);
                AccountDetail::createDataSaveDept($accounts, 6411, abs($diff_amount), AccountDetail::TYPE_HAS, [35241],
                    ['group' => $group], $note);
            }
        }
        if ($run) {
            $group += 1;
        }
    }

    /**
     * @param $settlement_contract
     * @param $product_export
     * @param $borrow_sell
     * @param $support_accounting_departments
     * @param $settlement_departments
     * @param $accounts
     * @param $group
     * @return void
     */
    public static function importSellReturn(
        $settlement_contract,
        $product_export,
        $borrow_sell,
        $support_accounting_departments,
        $settlement_departments,
        &$accounts,
        $group
    )
    {
        $note = "$group. Hạch toán nhập trả lại";
        foreach ($support_accounting_departments as $k => $department) {
            if (100 != intval($settlement_departments[$k]->receive_percent)) {
                $sum35241_debt = self::getAmountAccountingToAccountNumber($settlement_contract, 148, $product_export, $borrow_sell, 5,
                    1,
                    $department->department_id, true);
                $sum35241_has = self::getAmountAccountingToAccountNumber($settlement_contract, 148, $product_export, $borrow_sell, 5,
                    2,
                    $department->department_id, true);

                $export_amount = $sum35241_debt - $sum35241_has;
                $settlement_amount = $export_amount * $settlement_departments[$k]->receive_percent / 100;
                if ($export_amount - $settlement_amount != 0) {
                    $diff_amount = abs($export_amount - $settlement_amount);
                    $employees = $department->employees;

                    // nhân viên
                    foreach ($employees as $employee) {
                        $amount = $diff_amount * $department->diff_employee_percent / 100 * $employee['commission_sale_percent'] / 100;
                        AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [35241],
                            [Employee::class => $employee['employee_id'], Work::class => 5, 'group' => $group], $note);
                        AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_HAS, [6411],
                            [Employee::class => $employee['employee_id'], Work::class => 5, 'group' => $group], $note);
                    }
                    // trưởng bộ phận
                    foreach ($employees as $employee) {
                        $manager_part = $e->employee->info->part->part_lead ?? null;
                        if ($manager_part) {
                            $amount = $diff_amount * $department->diff_part_lead_percent / 100 * $employee['commission_sale_percent'] / 100;
                            AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT,
                                [35241],
                                [Employee::class => $employee['employee_id'], Work::class => 5, 'group' => $group],
                                $note);
                            AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_HAS, [6411],
                                [Employee::class => $employee['employee_id'], Work::class => 5, 'group' => $group],
                                $note);
                        }
                    }

                    // trưởng phòng
                    $manager_department = self::getManagerDepartment($department);
                    if ($manager_department) {
                        $amount = abs($diff_amount * $department->diff_department_lead_percent / 100);
                        AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [35241],
                            [Employee::class => $manager_department->id, Work::class => 5, 'group' => $group], $note);
                        AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_HAS, [6411],
                            [Employee::class => $manager_department->id, Work::class => 5, 'group' => $group], $note);
                    }
                }
            }
        }
    }

    /**
     * @param $department
     * @return null
     */
    public static function getManagerDepartment($department)
    {
        if ($department->is_main) {
            $department_root = $department->department_root;
        } else {
            $department_root = $department->objectable;
        }

        return $department_root->department_lead ?: null;
    }

    /**
     * @param $accounts
     * @param $diff_amount
     * @param $department
     * @param $group
     * @return void
     */
    public static function tndn(&$accounts, $diff_amount, $department, &$group)
    {
        $note = "$group. Nếu mục 13 <0 và thuế TNDN có chênh lệch âm (Mục 14)";
        // nhân viên
        foreach ($department->employees as $e) {
            $amount = $diff_amount * ($department->month_employee_percent / 100) * ($e['commission_sale_percent'] / 100);
            // Thuế thu nhập doanh nghiệp
            AccountDetail::createDataSaveDept($accounts, 3334, $amount, AccountDetail::TYPE_DEPT, [3351],
                [Employee::class => $e['employee_id'], Work::class => 5, 'group' => $group], $note);

            // Chi phí phải trả
            AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [3334],
                ['group' => $group], $note);
        }
        // trưởng bộ phận
        foreach ($department->employees as $e) {
            $manager_part = $e->employee->info->part->part_lead ?? null;
            if ($manager_part) {
                $amount = $diff_amount * ($department->month_part_lead_percent / 100) * ($e['commission_sale_percent'] / 100);
                // Thuế thu nhập doanh nghiệp
                AccountDetail::createDataSaveDept($accounts, 3334, $amount, AccountDetail::TYPE_DEPT, [3351],
                    [Employee::class => $manager_part->id, Work::class => 5, 'group' => $group], $note);

                // Chi phí phải trả
                AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [3334],
                    ['group' => $group], $note);
            }
        }
        // trưởng phòng
        $manager_department = self::getManagerDepartment($department);
        if ($manager_department) {
            $amount = $diff_amount * ($department->month_department_lead_percent / 100);
            // Thuế thu nhập doanh nghiệp
            AccountDetail::createDataSaveDept($accounts, 3334, $amount, AccountDetail::TYPE_DEPT, [3351],
                [Employee::class => $manager_department->id, Work::class => 5, 'group' => $group], $note);

            // Chi phí phải trả
            AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [3334],
                ['group' => $group], $note);
        }
        $group += 1;
    }

    /**
     * @param $accounts
     * @param $amount_extra
     * @param $tndn_extra_option
     * @param $customer_id
     * @param $department
     * @param $group
     * @return void
     */
    public static function tndnExtra(&$accounts, $amount_extra, $tndn_extra_option, $customer_id, $department, &$group)
    {
        if ($tndn_extra_option == 1) {
            $work_id = 12;
        } elseif ($tndn_extra_option == 2) {
            $work_id = 13;
        } else {
            $work_id = 14;
        }
        $note = "$group. Hạch toán Thuế TNCN tạm tính thu thêm";

        if ($work_id == 12) {
            AccountDetail::createDataSaveDept($accounts, 3351, $amount_extra, AccountDetail::TYPE_DEPT, [3334],
                [Customer::class => $customer_id, Work::class => $work_id, 'group' => $group], $note);
            AccountDetail::createDataSaveDept($accounts, 3334, $amount_extra, AccountDetail::TYPE_HAS, [3351],
                ['group' => $group], $note);
        } else {
            // nhân viên
            foreach ($department->employees as $e) {
                $amount = $amount_extra * ($department->month_employee_percent / 100) * ($e['commission_sale_percent'] / 100);
                // Thuế thu nhập doanh nghiệp
                AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [3334],
                    [Employee::class => $e['employee_id'], Work::class => $work_id, 'group' => $group], $note);

                // Chi phí phải trả
                AccountDetail::createDataSaveDept($accounts, 3334, $amount, AccountDetail::TYPE_HAS, [3351],
                    ['group' => $group], $note);
            }
            // trưởng bộ phận
            foreach ($department->employees as $e) {
                $manager_part = $e->employee->info->part->part_lead ?? null;
                if ($manager_part) {
                    $amount = $amount_extra * ($department->month_part_lead_percent / 100) * ($e['commission_sale_percent'] / 100);
                    // Thuế thu nhập doanh nghiệp
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [3334],
                        [Employee::class => $manager_part->id, Work::class => $work_id, 'group' => $group], $note);

                    // Chi phí phải trả
                    AccountDetail::createDataSaveDept($accounts, 3334, $amount, AccountDetail::TYPE_HAS, [3351],
                        ['group' => $group], $note);
                }
            }
            // trưởng phòng
            $manager_department = self::getManagerDepartment($department);
            if ($manager_department) {
                $amount = $amount_extra * ($department->month_department_lead_percent / 100);
                // Thuế thu nhập doanh nghiệp
                AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [3334],
                    [Employee::class => $manager_department->id, Work::class => $work_id, 'group' => $group], $note);

                // Chi phí phải trả
                AccountDetail::createDataSaveDept($accounts, 3334, $amount, AccountDetail::TYPE_HAS, [3351],
                    ['group' => $group], $note);
            }
        }
        $group += 1;
    }

    /**
     * @param $accounts
     * @param $diff_amount
     * @param $department
     * @param $group
     * @return void
     */
    public static function tndnOther(&$accounts, $diff_amount, $department, &$group)
    {
        $note = "$group. Nếu thuế TNDN có chênh lệch dương (Mục 14)";
        // nhân viên
        foreach ($department->employees as $e) {
            $amount = $diff_amount * ($department->month_employee_percent / 100) * ($e['commission_sale_percent'] / 100);
            // Chi phí phải trả
            AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [3334],
                [Employee::class => $e['employee_id'], Work::class => 5, 'group' => $group], $note);
            // Thuế thu nhập doanh nghiệp
            AccountDetail::createDataSaveDept($accounts, 3334, $amount, AccountDetail::TYPE_HAS, [3351],
                ['group' => $group], $note);
        }
        // trưởng bộ phận
        foreach ($department->employees as $e) {
            $manager_part = $e->employee->info->part->part_lead ?? null;
            if ($manager_part) {
                $amount = $diff_amount * ($department->month_part_lead_percent / 100) * ($e['commission_sale_percent'] / 100);
                // Chi phí phải trả
                AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [3334],
                    [Employee::class => $manager_part->id, Work::class => 5, 'group' => $group], $note);
                // Thuế thu nhập doanh nghiệp
                AccountDetail::createDataSaveDept($accounts, 3334, $amount, AccountDetail::TYPE_HAS, [3351],
                    ['group' => $group], $note);
            }
        }
        // trưởng phòng
        $manager_department = self::getManagerDepartment($department);
        if ($manager_department) {
            $amount = $diff_amount * ($department->month_department_lead_percent / 100);
            // Chi phí phải trả
            AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [3334],
                [Employee::class => $manager_department->id, Work::class => 5, 'group' => $group], $note);
            // Thuế thu nhập doanh nghiệp
            AccountDetail::createDataSaveDept($accounts, 3334, $amount, AccountDetail::TYPE_HAS, [3351],
                ['group' => $group], $note);
        }
        $group += 1;
    }
}

<?php

namespace App\Services\Sale\WarrantyRepair\Settlement;


use App\Employee;
use App\Jobs\SettlementWrHandleAccounting;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Work;
use App\Model\Common\Department;
use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Customer;
use App\Model\Customers\WrSettlement\WrSettlementContractDetail;
use App\Model\Sale\Firm\Settlement\FirmSettlementContractDetail;
use App\Model\Sale\SettlementContract;
use App\Model\Sale\SettlementContractDepartment;
use App\Model\Sale\SettlementContractEmployee;
use App\Model\Sale\SettlementContractTab;
use App\Model\Warehouse\ProductImport;
use Illuminate\Support\Facades\DB;

class WrSettlementContractAccountingService
{
    /**
     * Tính toán lại thông tin hạch toán và lưu vào bảng
     * @param $settlement_contract
     * @param $request
     * @return void
     */
    public static function processAccounting($settlement_contract, $request)
    {
        $after_commission_percent = $request->settlement_after_commission_percent;

        $contractable = $settlement_contract->contractable;
        $support_accounting = $contractable->support_accounting()->with(['department_main.employees'])->first();

        // lưu thông tin phụ lục giảm
        $month_percent = null;
        $result = $contractable->toArray();
        $support_detail = WrSettlementContractService::getSupportAccountingInfo($support_accounting->toArray());
        $receive_percent = $request->receive_percent;

        $result['annex_info'] = WrSettlementContractService::getSettlementInfo($contractable, $support_accounting,
            $settlement_contract->days_overdue, 'annex', $settlement_contract->calculate_interest, 100);

        $result['export_info'] = WrSettlementContractService::getSettlementInfo($contractable, $support_accounting,
            $settlement_contract->days_overdue, 'export', $settlement_contract->calculate_interest, $request->receive_percent);

        $result['settlement_info'] = WrSettlementContractService::getSettlementInfo($contractable, $support_accounting,
            $settlement_contract->days_overdue, 'settlement', $settlement_contract->calculate_interest, $request->receive_percent);

        $result['days_overdue'] = $settlement_contract->days_overdue;
        $result['contract_code'] = $contractable->code;
        $result['support_accounting'] = $support_detail;
        $settlement_tabs = [];
        $settlement_tabs[] = $result;
        WrSettlementContractService::getSettlementAdditionAnnex($result, $contractable, $settlement_contract->calculate_interest, $settlement_tabs);
        self::storeSettlementTab($settlement_tabs, $settlement_contract, $request);

        $month_percent = $request->settlement_month_percent;
        $annex_detail = self::saveSettlementContractDetail($result['annex_info'], $settlement_contract, 100, $month_percent, $after_commission_percent,'annex');

        // lưu thông tin theo xuất hàng
        $export_detail = self::saveSettlementContractDetail($result['export_info'], $settlement_contract, $receive_percent, $month_percent, $after_commission_percent, 'export');

        // lưu thông tin theo quyết toán
        $settlement_detail = self::saveSettlementContractDetail($result['settlement_info'], $settlement_contract, $receive_percent, $month_percent, $after_commission_percent, 'settlement');

        if ($settlement_detail['type'] == 2) {
            $settlement_contract->commission_sale = $settlement_detail['commission_sale'];
            $settlement_contract->save();
        }
        
        // xử lý hạch toán
        //SettlementWrHandleAccounting::dispatch($settlement_contract, $export_detail, $annex_detail, $settlement_detail, $support_detail);
        WrSettlementContractAccountingService::handleAccounting($settlement_contract, $export_detail, $annex_detail, $settlement_detail,
        $support_detail);

    }

    public static function storeSettlementTab($settlement_tabs, $settlement_contract, $request) {
        $after_commission_percent = $request->settlement_after_commission_percent ?? null;
        foreach ($settlement_tabs as $settlement_tab) {
            $settlement_contract_tab = new SettlementContractTab();
            $settlement_contract_tab->settlement_id = $settlement_contract->id;
            $settlement_contract_tab->contractable_id = $settlement_tab['id'];
            $settlement_contract_tab->contractable_type = WrServiceContract::class;
            $settlement_contract_tab->contract_code = $settlement_tab['code'];
            $settlement_contract_tab->save();
            self::saveSettlementContractDetail($settlement_tab['annex_info'], $settlement_contract_tab, 100, null, $after_commission_percent, 'annex', true);
            $receive_percent = $request->receive_percent ?? 100;
            $month_percent = $request->settlement_month_percent ?? null;
            // lưu thông tin theo xuất hàng
            self::saveSettlementContractDetail($settlement_tab['export_info'], $settlement_contract_tab, $receive_percent, $month_percent, $after_commission_percent, 'export', true);
            // lưu thông tin theo quyết toán
            self::saveSettlementContractDetail($settlement_tab['settlement_info'], $settlement_contract_tab, $receive_percent, $month_percent, $after_commission_percent, 'settlement', true);
        }
    }

    /**
     * @param $contractable
     * @param $support_accounting
     * @param $settlement_contract
     * @param $receive_percent
     * @param $month_percent
     * @param $after_commission_percent
     * @param $revenue_calculates_productivity_bonus
     * @param string $type_info
     * @param array $support_data
     * @param array $annex_data
     * @param array $export_data
     * @return FirmSettlementContractDetail
     */
    public static function saveSettlementContractDetail(
        $data,
        $settlement_contract,
        $receive_percent,
        $month_percent,
        $after_commission_percent,
        string $type_info = 'export',
        $is_tab = false
    )
    {
        $settlement_info = array_merge($data, [
            "contractable_id" => $settlement_contract->contractable_id,
            "contractable_type" => $settlement_contract->contractable_type
        ]);
        if ($is_tab) {
            $settlement_info['settlement_tab_id'] = $settlement_contract->id;
        } else {
            $settlement_info['settlement_contract_id'] = $settlement_contract->id;
        }


        if ($type_info == 'export') {
            $settlement_info['type'] = 1;
        } elseif ($type_info == 'settlement') {
            $settlement_info['type'] = 2;
        } else {
            $settlement_info['type'] = 3;
        }
        $detail = new WrSettlementContractDetail();
        $detail->fill($settlement_info);
        $detail->save();

        // lưu thông tin phòng thực hiện và phòng hỗ trợ
        self::saveDepartment($settlement_contract->id, $detail->id, $receive_percent, $month_percent,
            $after_commission_percent, $settlement_info['department_main'], $is_tab);

        return $detail;
    }

    /**
     * @param $settlement_contract_id
     * @param $settlement_contract_detail_id
     * @param $receive_percent
     * @param $month_percent
     * @param $after_commission_percent
     * @param $data
     * @return void
     */
    public static function saveDepartment(
        $settlement_contract_id,
        $settlement_contract_detail_id,
        $receive_percent,
        $month_percent,
        $after_commission_percent,
        $data,
        $is_tab = false
    )
    {

        // tính lại theo % Thưởng năng suất trước khi lưu
        $data['month_percent'] = $month_percent ?: $data['month_percent'];
        $data['after_commission_percent'] = $after_commission_percent ?: $data['after_commission_percent'] * $receive_percent / 100;
        $data['commission_get_percent'] = $data['month_percent'] + $data['after_commission_percent'];

        $month_amount = ($data['month_percent'] * $data['commission_sale'] / 100);
        $data['month_amount'] = $month_amount;

        $after_commission_amount = ($data['after_commission_percent'] * $data['commission_sale'] / 100);
        $data['after_commission_amount'] = $after_commission_amount;
        $data['commission_get'] = $month_amount + $after_commission_amount;

        $employee_percent = $data['month_employee_percent'];
        $part_percent = $data['month_part_lead_percent'];
        $department_percent = $data['month_department_lead_percent'];

        $data['month_employee_amount'] = $employee_percent * $month_amount / 100;
        $data['month_part_lead_amount'] = $part_percent * $month_amount / 100;
        $data['month_department_lead_amount'] = $department_percent * $month_amount / 100;

        $data['after_settlement_employee_amount'] = $employee_percent * $after_commission_amount / 100;
        $data['after_settlement_part_lead_amount'] = $part_percent * $after_commission_amount / 100;
        $data['after_settlement_department_lead_amount'] = $department_percent * $after_commission_amount / 100;

        $data['total_commission_get_diff'] = $data['diff'] + $data['commission_get'];

        if ($is_tab) {
            $data['settlement_tab_id'] = $settlement_contract_id;
        } else {
            $data['settlement_contract_id'] = $settlement_contract_id;
        }
        $data['wr_settlement_contract_detail_id'] = $settlement_contract_detail_id;
        $data['receive_percent'] = $receive_percent;
        $d = new SettlementContractDepartment();
        $d->fill($data);
        $d->save();
        foreach ($data['employees'] as $employee) {
            $e = new SettlementContractEmployee();
            $e->fill([
                "settlement_contract_department_id" => $d->id,
                "contractable_id" => $data['contractable_id'],
                "contractable_type" => $data['contractable_type'],

                "employee_id" => $employee["employee_id"],
                "employee_name" => $employee["employee_name"],
                "employee_code" => $employee["employee_code"],
                "is_main" => $employee['is_main'],
                "commission_sale_percent" => $employee["commission_sale_percent"],
                "commission_sale" => $employee["commission_sale"],
                "part_id" => $employee["part_id"]
            ]);
            if ($is_tab) {
                $e->settlement_tab_id = $settlement_contract_id;
            } else {
                $e->settlement_contract_id = $settlement_contract_id;
            }
            $e->save();
        }
    }

    /**
     * @param $settlement_contract
     * @param $export_detail
     * @param $annex_detail
     * @param $settlement_detail
     * @param $support_accounting
     * @return void
     */
    public static function handleAccounting(
        $settlement_contract,
        $export_detail,
        $annex_detail,
        $settlement_detail,
        $support_accounting
    )
    {
        $accounts = [];
        $group = 1;
        $employee_id = $settlement_contract->created_by;
        // 1. Hạch toán Thưởng thực hiện hợp đồng
        self::bonusContractAccounting($accounts, $export_detail, $annex_detail,
            $settlement_detail, $support_accounting, $employee_id, $group);
        // 2. Thuế TNCN tạm tính
        self::taxTNCNAccounting($accounts, $export_detail, $annex_detail, $support_accounting,
            $settlement_detail->department_main, $group);

        $support_accounting['departments'][] = $support_accounting['department_main'];
        // 3. Hạch toán thưởng năng suất tháng
        self::commissionAccounting($accounts, $settlement_contract, $export_detail,
            $annex_detail, $settlement_detail, $support_accounting, $group);
        // 4. Hạch toán thưởng năng suất quý
        self::afterSettlement($accounts, $export_detail->departments,
            $annex_detail->departments, $settlement_detail->departments, $support_accounting['departments'], $group);
        // 5. Hạch toán quỹ rủi ro
        self::riskFundAmount($accounts, $export_detail->departments,
            $annex_detail->departments, $support_accounting['departments'], $group);
        // 6. Hạch toán tiền lãi (Nếu có) : Chỉ hạch toán khi có duy nhất 1 phòng tham gia Hợp đồng
        if ($settlement_contract->calculate_interest && $settlement_contract->amount_interest && count($settlement_detail->departments) == 1) {
            $department_main = $settlement_detail->department_main;
            self::amountInterest($accounts, $department_main,
                $department_main->employees,
                $settlement_contract->amount_interest, $group);
        }
        // 7. Hạch toán nhập trả lại
        self::importSellReturn($settlement_contract, $settlement_detail->departments, $accounts, $group);
        // 8. Hạch toán tiền vận chuyển
        self::deliveryAccounting($settlement_contract,
            $support_accounting, $settlement_detail, $accounts, $employee_id, $group);
        AccountDetail::saveAccountDetail($accounts, $settlement_contract->id, SettlementContract::class,
            $settlement_contract->contractable_id, $settlement_contract->contractable_type);

        // 10.  Hạch toán nếu sau quyết toán tài khoản 35241 còn số dư
        $accounts = [];
        $departments = $settlement_detail->departments;
        $employees = [];
        $department_ids = [];
        foreach ($departments as $department) {
            $d_employees = $department->employees;
            foreach ($d_employees as $employee) {
                $employees[] = $employee['employee_id'];
                $department_ids[$employee['employee_id']] = $department->department_id;
                $manager_part = $employee->employee->info->part->part_lead ?? null;
                if ($manager_part) {
                    $employees[] = $manager_part->id;
                    $department_ids[$manager_part->id] = $department->department_id;
                }
            }
            $manager_department = self::getManagerDepartment($department);
            if ($manager_department) {
                $employees[] = $manager_department->id;
                $department_ids[$manager_department->id] = $department->department_id;
            }
        }
        $works = Work::getByCode();
        self::afterSettlementAccounting($settlement_contract, 5211, $accounts, $group, $employee_id, $employees, [$works['TTHHD']], $department_ids);
        self::afterSettlementAccounting($settlement_contract, 6411, $accounts, $group, null, $employees, [$works['TNST'], $works['TNSQ']], $department_ids);
        AccountDetail::saveAccountDetail($accounts, $settlement_contract->id, SettlementContract::class,
            $settlement_contract->contractable_id, $settlement_contract->contractable_type);

        // 9. Hạch toán phân chia doanh số cho những người tham gia hợp đồng
        $accounts = [];
        self::salesDivisionAccounting($settlement_contract, $settlement_detail->departments, 5111,
            AccountDetail::TYPE_HAS, $accounts, $employee_id, $group);
        self::salesDivisionAccounting($settlement_contract, $settlement_detail->departments, 5113,
            AccountDetail::TYPE_HAS, $accounts, $employee_id, $group);
        self::salesDivisionAccounting($settlement_contract, $settlement_detail->departments, 5211,
            AccountDetail::TYPE_DEPT, $accounts, $employee_id, $group);
        self::salesDivisionAccounting($settlement_contract, $settlement_detail->departments, 5212,
            AccountDetail::TYPE_DEPT, $accounts, $employee_id, $group);
        self::salesDivisionAccounting($settlement_contract, $settlement_detail->departments, 5213,
            AccountDetail::TYPE_DEPT, $accounts, $employee_id, $group);
        AccountDetail::saveAccountDetail($accounts, $settlement_contract->id, SettlementContract::class,
            $settlement_contract->contractable_id, $settlement_contract->contractable_type);

    }

    /**
     * 1. Hạch toán thưởng thực hiện hợp đồng
     * @param $accounts
     * @param $export_detail
     * @param $annex_detail
     * @param $settlement_detail
     * @param $support_accounting
     * @param $created_by
     * @param $group
     * @return void
     */
    public static function bonusContractAccounting(
        &$accounts,
        $export_detail,
        $annex_detail,
        $settlement_detail,
        $support_accounting,
        $created_by,
        &$group
    )
    {
        $works = Work::getByCode();
        $note = "$group. Hạch toán Thưởng thực hiện hợp đồng";
        $amount = $settlement_detail->contract_performance_bonus_after_vat;
        $department_main = $settlement_detail->department_main;
        $manager_part_accounted = [];
        $employees = $department_main->employees;
        foreach ($employees as $employee) {
            $manager_part = $employee->part->part_lead ?? null;
            if ($manager_part && !in_array($manager_part->id, $manager_part_accounted)) {
                $manager_part_accounted[] = $manager_part->id;
            }
            $bonus_amount = round($amount * ($employee->commission_sale_percent / 100) * ($department_main->diff_employee_percent / 100));
            AccountDetail::createDataSaveDept($accounts, 35241, abs($bonus_amount), AccountDetail::TYPE_DEPT, [3351],
                [Employee::class => $employee->employee_id, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
            AccountDetail::createDataSaveDept($accounts, 3351, abs($bonus_amount), AccountDetail::TYPE_HAS, [35241],
                [Employee::class => $employee->employee_id, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
        }

        // trưởng bộ phận
        foreach ($manager_part_accounted as $part_lead) {
            $bonus_amount = round($amount * ($department_main->diff_part_lead_percent / 100));
            AccountDetail::createDataSaveDept($accounts, 35241, abs($bonus_amount), AccountDetail::TYPE_DEPT, [3351],
                [Employee::class => $part_lead, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
            AccountDetail::createDataSaveDept($accounts, 3351, abs($bonus_amount), AccountDetail::TYPE_HAS, [35241],
                [Employee::class => $part_lead, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
        }
        // trưởng phòng
        $department_lead = $department_main->department_root->department_lead ?? null;
        if ($department_lead) {
            $bonus_amount = round($amount * ($department_main->diff_department_lead_percent / 100));
            AccountDetail::createDataSaveDept($accounts, 35241, abs($bonus_amount), AccountDetail::TYPE_DEPT, [3351],
                [Employee::class => $department_lead->id, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
            AccountDetail::createDataSaveDept($accounts, 3351, abs($bonus_amount), AccountDetail::TYPE_HAS, [35241],
                [Employee::class => $department_lead->id, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
        }

        $amount = round(($export_detail->contract_performance_bonus_after_vat)
            - ($support_accounting['contract_performance_bonus_after_vat'])
            + ($annex_detail->contract_performance_bonus_after_vat));
        if ($amount < 0) {
            $note = "$group. Hạch toán Thưởng thực hiện hợp đồng - chênh lệch(-)";
            foreach ($employees as $employee) {
                $bonus_amount = round($amount * ($employee->commission_sale_percent / 100) * ($department_main->diff_employee_percent / 100));
                AccountDetail::createDataSaveDept($accounts, 35241, abs($bonus_amount), AccountDetail::TYPE_DEPT, [5211],
                    [Employee::class => $employee->employee_id, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 5211, abs($bonus_amount), AccountDetail::TYPE_HAS, [35241],
                    [Employee::class => $created_by, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
            }
            // trưởng bộ phận
            foreach ($manager_part_accounted as $part_lead) {
                $bonus_amount = round($amount * ($department_main->diff_part_lead_percent / 100));
                AccountDetail::createDataSaveDept($accounts, 35241, abs($bonus_amount), AccountDetail::TYPE_DEPT, [5211],
                    [Employee::class => $part_lead, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 5211, abs($bonus_amount), AccountDetail::TYPE_HAS, [35241],
                    [Employee::class => $created_by, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
            }
            // trưởng phòng
            if ($department_lead) {
                $bonus_amount = round($amount * ($department_main->diff_department_lead_percent / 100));
                AccountDetail::createDataSaveDept($accounts, 35241, abs($bonus_amount), AccountDetail::TYPE_DEPT, [5211],
                    [Employee::class => $department_lead->id, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 5211, abs($bonus_amount), AccountDetail::TYPE_HAS, [35241],
                    [Employee::class => $created_by, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
            }
        } elseif ($amount > 0) {
            $note = "$group. Hạch toán Thưởng thực hiện hợp đồng - chênh lệch (+)";
            foreach ($employees as $employee) {
                $bonus_amount = round($amount * ($employee->commission_sale_percent / 100) * ($department_main->diff_employee_percent / 100));
                AccountDetail::createDataSaveDept($accounts, 5211, abs($bonus_amount), AccountDetail::TYPE_DEPT, [3351],
                    [Employee::class => $created_by, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 3351, abs($bonus_amount), AccountDetail::TYPE_HAS, [5211],
                    [Employee::class => $employee->employee_id, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
            }
            // trưởng bộ phận
            foreach ($manager_part_accounted as $part_lead) {
                $bonus_amount = round($amount * ($department_main->diff_part_lead_percent / 100));
                AccountDetail::createDataSaveDept($accounts, 5211, abs($bonus_amount), AccountDetail::TYPE_DEPT, [3351],
                    [Employee::class => $created_by, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 3351, abs($bonus_amount), AccountDetail::TYPE_HAS, [5211],
                    [Employee::class => $part_lead, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
            }
            // trưởng phòng
            if ($department_lead) {
                $bonus_amount = round($amount * ($department_main->diff_department_lead_percent / 100));
                AccountDetail::createDataSaveDept($accounts, 5211, abs($bonus_amount), AccountDetail::TYPE_DEPT, [3351],
                    [Employee::class => $created_by, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 3351, abs($bonus_amount), AccountDetail::TYPE_HAS, [5211],
                    [Employee::class => $department_lead->id, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
            }
        }
        $group += 1;
    }

    /**
     * 2. Hạch toán Thuế TNCN tạm tính
     * @param $accounts
     * @param $export_detail
     * @param $annex_detail
     * @param $support_accounting
     * @param $department_main
     * @param $group
     * @return void
     */
    public static function taxTNCNAccounting(
        &$accounts,
        $export_detail,
        $annex_detail,
        $support_accounting,
        $department_main,
        &$group
    )
    {
        $works = Work::getByCode();
        $amount = round($export_detail->personal_income_tax - $support_accounting['personal_income_tax'] + $annex_detail->personal_income_tax);
        $manager_part_accounted = [];
        $employees = $department_main->employees;

        if ($amount < 0) {
            $note = "$group. Hạch toán Thuế TNCN tạm tính - chênh lệch(-)";
            foreach ($employees as $employee) {
                $manager_part = $employee->part->part_lead ?? null;
                if ($manager_part && !in_array($manager_part->id, $manager_part_accounted)) {
                    $manager_part_accounted[] = $manager_part->id;
                }
                $vat_amount = round($amount * ($employee->commission_sale_percent / 100) * ($department_main->diff_employee_percent / 100));
                AccountDetail::createDataSaveDept($accounts, 3335, abs($vat_amount), AccountDetail::TYPE_DEPT, [35241],
                    [Employee::class => $employee->employee_id, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 35241, abs($vat_amount), AccountDetail::TYPE_HAS, [3335],
                    [Employee::class => $employee->employee_id, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
            }
            // trưởng bộ phận
            foreach ($manager_part_accounted as $part_lead) {
                $group = $group + 1;
                $vat_amount = round($amount * ($department_main->diff_part_lead_percent / 100));
                AccountDetail::createDataSaveDept($accounts, 3335, abs($vat_amount), AccountDetail::TYPE_DEPT, [35241],
                    [Employee::class => $part_lead, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 35241, abs($vat_amount), AccountDetail::TYPE_HAS, [3335],
                    [Employee::class => $part_lead, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
            }
            // trưởng phòng
            $department_lead = $department_main->department_root->department_lead ?? null;
            if ($department_lead) {
                $group = $group + 1;
                $vat_amount = round($amount * ($department_main->diff_department_lead_percent / 100));
                AccountDetail::createDataSaveDept($accounts, 3335, abs($vat_amount), AccountDetail::TYPE_DEPT, [35241],
                    [Employee::class => $department_lead->id, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 35241, abs($vat_amount), AccountDetail::TYPE_HAS, [3335],
                    [Employee::class => $department_lead->id, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
            }
        } elseif ($amount > 0) {
            $note = "$group. Hạch toán Thuế TNCN tạm tính - chênh lệch (+)";
            foreach ($employees as $employee) {
                $manager_part = $employee->part->part_lead ?? null;
                if ($manager_part && !in_array($manager_part->id, $manager_part_accounted)) {
                    $manager_part_accounted[] = $manager_part->id;
                }
                $vat_amount = round($amount * ($employee->commission_sale_percent / 100) * ($department_main->diff_employee_percent / 100));
                AccountDetail::createDataSaveDept($accounts, 35241, abs($vat_amount), AccountDetail::TYPE_DEPT, [3335],
                    [Employee::class => $employee->employee_id, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 3335, abs($vat_amount), AccountDetail::TYPE_HAS, [35241],
                    [Employee::class => $employee->employee_id, 'employee_department_id' => $department_main->department_id, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
            }
            // trưởng bộ phận
            foreach ($manager_part_accounted as $part_lead) {
                $group = $group + 1;
                $vat_amount = round($amount * ($department_main->diff_part_lead_percent / 100));
                AccountDetail::createDataSaveDept($accounts, 35241, abs($vat_amount), AccountDetail::TYPE_DEPT, [3335],
                    [Employee::class => $part_lead, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 3335, abs($vat_amount), AccountDetail::TYPE_HAS, [35241],
                    [Employee::class => $part_lead, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
            }
            // trưởng phòng
            $department_lead = $department_main->department_root->department_lead ?? null;
            if ($department_lead) {
                $group = $group + 1;
                $vat_amount = round($amount * ($department_main->diff_department_lead_percent / 100));
                AccountDetail::createDataSaveDept($accounts, 35241, abs($vat_amount), AccountDetail::TYPE_DEPT, [3335],
                    [Employee::class => $department_lead->id, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 3335, abs($vat_amount), AccountDetail::TYPE_HAS, [35241],
                    [Employee::class => $department_lead->id, 'employee_department_id' => $department_main->department_id, Work::class => $works['TTHHD'], 'group' => $group], $note);
            }
        }
        $group += 1;
    }

    /**
     * Hạch toán thưởng năng suất tháng
     * @param $accounts
     * @param $settlement_contract
     * @param $export_detail
     * @param $annex_detail
     * @param $settlement_detail
     * @param $support_accounting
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
        &$group
    )
    {
        $works = Work::getByCode();
        // TH theo dự toán hoa hồng tháng là 0%
        if (!floatval($support_accounting['departments'][0]['month_percent'])) {
            foreach ($settlement_detail->departments as $department) {
                $note = "$group. Hạch toán thưởng năng suất tháng - TH theo dự toán hoa hồng tháng là 0%";
                // nhân viên
                foreach ($department->employees as $e) {
                    $amount = $department->month_employee_amount * $e['commission_sale_percent'] / 100;
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [3351],
                        ['group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [6411],
                        [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                }

                // trưởng bộ phận
                foreach ($department->employees as $e) {
                    $manager_part = $e->employee->info->part->part_lead ?? null;
                    if ($manager_part) {
                        $amount = $department->month_part_lead_amount * $e['commission_sale_percent'] / 100;
                        AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [3351],
                            ['group' => $group], $note);
                        AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [6411],
                            [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $amount = $department->month_department_lead_amount;
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [3351],
                        ['group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [6411],
                        [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                }
            }
        } else {
            // TH theo dự toán hoa hồng tháng là != 0%
            $sum3351 = self::getAmountAccountingToAccountNumber($settlement_contract, 117);

            $sum35241_has = self::getAmountAccountingToAccountNumber($settlement_contract, 148);
            $sum35241_debt = self::getAmountAccountingToAccountNumber($settlement_contract, 148, 4, 1);
            $sum35241 = $sum35241_has - $sum35241_debt;

            if (!intval($sum3351) && intval($sum35241)) {
                self::commissionAccountingCase1($accounts, $export_detail->departments, $annex_detail->departments,
                    $settlement_detail->departments, $support_accounting['departments'], $group);
            } elseif (intval($sum3351) && !intval($sum35241)) {
                self::commissionAccountingCase2($accounts, $export_detail->departments, $annex_detail->departments,
                    $support_accounting['departments'], $group);
            } else {
                $total_month_amount = 0;
                foreach ($settlement_detail->departments as $k => $department) {
                    $total_month_amount += ($department->month_employee_amount + $department->month_part_lead_amount + $department->month_department_lead_amount);
                }
                $diff_amount = $total_month_amount - $sum3351;
                if ($diff_amount > 0) {
                    self::commissionAccountingCase3($accounts, $export_detail->departments, $diff_amount, $group);
                } elseif ($diff_amount < 0) {
                    self::commissionAccountingCase4($accounts, $export_detail->departments,
                        $sum35241, $sum3351, $total_month_amount, $group);
                }

            }
        }
        $group += 1;
    }

    /**
     * @param $settlement_contract
     * @param $account_id
     * @param int $work_id
     * @param int $type
     * @param null $department_id
     * @param bool $is_import_return
     * @return int|mixed
     */
    public static function getAmountAccountingToAccountNumber(
        $settlement_contract,
        $account_id,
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
                'type' => $type
            ]);
        if ($work_id) {
            $sum_query->where('work_id', $work_id);
        }
        if ($is_import_return) {
            $sum_query->where('invoiceable_type', ProductImport::class);
        }

        if ($department_id) {
            $sum_query->where('department_id', $department_id);
        }

        return $sum_query->sum('money_value_exchange');
    }

    public static function getAmountDelivery ($contractable_id, $account_id) {
        $sum_query = AccountDetail::query()
        ->select([
            DB::raw('SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE (0 - money_value_exchange) END) as amount')
        ])
        ->where([
            "contractable_id" => $contractable_id,
            "contractable_type" => WrServiceContract::class,
            'account_id' => $account_id,
            'work_id' => 10
        ]);

        $result = $sum_query->first();
        return $result->amount ?? 0;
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
        $works = Work::getByCode();
        foreach ($settlement_departments as $k => $department) {
            $month_amount = $export_departments[$k]->month_percent * $export_departments[$k]->commission_sale / 100;
            $sp_month_amount = $support_accounting_departments[$k]['month_percent'] * $support_accounting_departments[$k]['commission_sale'] / 100;
            $annex_month_amount = $annex_departments[$k]->month_percent * $annex_departments[$k]->commission_sale / 100;
            $diff_amount = $month_amount - $sp_month_amount + $annex_month_amount;

            $note = "$group. Hạch toán thưởng năng suất tháng - TH1 (+)";
            // nhân viên
            foreach ($department->employees as $e) {
                $amount = $department->month_employee_amount * $e['commission_sale_percent'] / 100;
                AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                    [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                    [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
            }
            // trưởng bộ phận
            foreach ($department->employees as $e) {
                $manager_part = $e->employee->info->part->part_lead ?? null;
                if ($manager_part) {
                    $amount = $department->month_part_lead_amount * $e['commission_sale_percent'] / 100;
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                        [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                        [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                }
            }

            // trưởng phòng
            $manager_department = self::getManagerDepartment($department);
            if ($manager_department) {
                $amount = $department->month_department_lead_amount;
                AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                    [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                    [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
            }

            if ($diff_amount < 0) {
                $note = "$group. Hạch toán thưởng năng suất tháng - TH1 (-)";
                // nhân viên
                $diff_employee_amount = abs($export_departments[$k]->month_employee_amount - $support_accounting_departments[$k]['month_employee_amount'] + $annex_departments[$k]->month_employee_amount);
                foreach ($department->employees as $e) {
                    $amount = $diff_employee_amount * $e['commission_sale_percent'] / 100;
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [35241],
                        ['group' => $group], $note);
                }
                // trưởng bộ phận
                $diff_part_amount = abs($export_departments[$k]->month_part_lead_amount - $support_accounting_departments[$k]['month_part_lead_amount'] + $annex_departments[$k]->month_part_lead_amount);
                foreach ($department->employees as $e) {
                    $manager_part = $e->employee->info->part->part_lead ?? null;
                    if ($manager_part) {
                        $amount = $diff_part_amount * $e['commission_sale_percent'] / 100;
                        AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                            [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                        AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [35241],
                            ['group' => $group], $note);
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $amount = abs($export_departments[$k]->month_department_lead_amount - $support_accounting_departments[$k]['month_department_lead_amount'] + $annex_departments[$k]->month_department_lead_amount);
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [35241],
                        ['group' => $group], $note);
                }
            } elseif ($diff_amount > 0) {
                $note = "$group. Hạch toán thưởng năng suất tháng - TH1 (+)";
                // nhân viên
                $diff_employee_amount = abs($export_departments[$k]->month_employee_amount - $support_accounting_departments[$k]['month_employee_amount'] + $annex_departments[$k]->month_employee_amount);
                foreach ($department->employees as $e) {
                    $amount = $diff_employee_amount * $e['commission_sale_percent'] / 100;
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [3351],
                        ['group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [6411],
                        [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                }
                // trưởng bộ phận
                $diff_part_amount = abs($export_departments[$k]->month_part_lead_amount - $support_accounting_departments[$k]['month_part_lead_amount'] + $annex_departments[$k]->month_part_lead_amount);
                foreach ($department->employees as $e) {
                    $manager_part = $e->employee->info->part->part_lead ?? null;
                    if ($manager_part) {
                        $amount = $diff_part_amount * $e['commission_sale_percent'] / 100;
                        AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [3351],
                            ['group' => $group], $note);
                        AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [6411],
                            [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $amount = abs($export_departments[$k]->month_department_lead_amount - $support_accounting_departments[$k]['month_department_lead_amount'] + $annex_departments[$k]->month_department_lead_amount);
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [3351],
                        ['group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [6411],
                        [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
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
        $works = Work::getByCode();
        foreach ($export_departments as $k => $department) {
            $month_amount = $department->month_percent * $department->commission_sale / 100;
            $sp_month_amount = $support_accounting_departments[$k]['month_percent'] * $support_accounting_departments[$k]['commission_sale'] / 100;
            $annex_month_amount = $annex_departments[$k]->month_percent * $annex_departments[$k]->commission_sale / 100;
            $diff_amount = $month_amount - $sp_month_amount + $annex_month_amount;
            if ($diff_amount < 0) {
                $note = "$group. Hạch toán thưởng năng suất tháng - TH2 (-)";
                // nhân viên
                $diff_employee_amount = abs($department->month_employee_amount - $support_accounting_departments[$k]['month_employee_amount']);
                foreach ($department->employees as $e) {
                    $amount = $diff_employee_amount * $e['commission_sale_percent'] / 100;
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [35241],
                        ['group' => $group], $note);
                }
                // trưởng bộ phận
                $diff_part_amount = abs($department->month_part_lead_amount - $support_accounting_departments[$k]['month_part_lead_amount']);
                foreach ($department->employees as $e) {
                    $manager_part = $e->employee->info->part->part_lead ?? null;
                    if ($manager_part) {
                        $amount = $diff_part_amount * $e['commission_sale_percent'] / 100;
                        AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                            [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                        AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [35241],
                            ['group' => $group], $note);
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $amount = abs($department->month_department_lead_amount - $support_accounting_departments[$k]['month_department_lead_amount']);
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [35241],
                        ['group' => $group], $note);
                }
            } elseif ($diff_amount > 0) {
                $note = "$group. Hạch toán thưởng năng suất tháng - TH2 (+)";
                // nhân viên
                $diff_employee_amount = abs($department->month_employee_amount - $support_accounting_departments[$k]['month_employee_amount']);
                foreach ($department->employees as $e) {
                    $amount = $diff_employee_amount * $e['commission_sale_percent'] / 100;
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [3351],
                        ['group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [6411],
                        [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                }
                // trưởng bộ phận
                $diff_part_amount = abs($department->month_part_lead_amount - $support_accounting_departments[$k]['month_part_lead_amount']);
                foreach ($department->employees as $e) {
                    $manager_part = $e->employee->info->part->part_lead ?? null;
                    if ($manager_part) {
                        $amount = $diff_part_amount * $e['commission_sale_percent'] / 100;
                        AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [3351],
                            ['group' => $group], $note);
                        AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [6411],
                            [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $amount = abs($department->month_department_lead_amount - $support_accounting_departments[$k]['month_department_lead_amount']);
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [3351],
                        ['group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [6411],
                        [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                }
            }
        }
    }

    /**
     * @param $accounts
     * @param $export_departments
     * @param $diff_amount
     * @param $group
     * @return void
     */
    public static function commissionAccountingCase3(
        &$accounts,
        $export_departments,
        $diff_amount,
        $group
    )
    {
        $works = Work::getByCode();
        foreach ($export_departments as $department) {
            $note = "$group. Hạch toán thưởng năng suất tháng - TH3 (+)";
            // nhân viên
            foreach ($department->employees as $e) {
                $amount = $diff_amount * ($department->commission_sale_percent / 100) * ($department->month_employee_percent / 100) * ($e['commission_sale_percent'] / 100);
                // Dự phòng phải trả
                AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                    [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);

                // Chi phí phải trả
                AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                    [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
            }
            // trưởng bộ phận
            foreach ($department->employees as $e) {
                $manager_part = $e->employee->info->part->part_lead ?? null;
                if ($manager_part) {
                    $amount = $diff_amount * ($department->commission_sale_percent / 100) * ($department->month_part_lead_percent / 100) * ($e['commission_sale_percent'] / 100);
                    // Dự phòng phải trả
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                        [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);

                    // Chi phí phải trả
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                        [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                }
            }
            // trưởng phòng
            $manager_department = self::getManagerDepartment($department);
            if ($manager_department) {
                $amount = $diff_amount * ($department->commission_sale_percent / 100) * ($department->month_department_lead_percent / 100);
                // Dự phòng phải trả
                AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                    [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);

                // Chi phí phải trả
                AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                    [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
            }
        }

        if ($diff_amount < 0) {
            $total = 0;
            $note = "$group. Hạch toán thưởng năng suất tháng - TH3 (-)";
            foreach ($export_departments as $department) {
                $diff_amount = abs($diff_amount);
                foreach ($department->employees as $e) {
                    $rate = ($department->commission_sale_percent / 100) * ($department->month_employee_percent / 100) * ($e['commission_sale_percent'] / 100);
                    $amount = $diff_amount * $rate;
                    $total += $amount;
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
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
                            [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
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
                        [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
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
     * @param $sum35241
     * @param $sum3351
     * @param $total_month_amount
     * @param $group
     * @return void
     */
    public static function commissionAccountingCase4(
        &$accounts,
        $export_departments,
        $sum35241,
        $sum3351,
        $total_month_amount,
        $group
    )
    {
        $works = Work::getByCode();
        $diff_3351 = $sum3351 - $total_month_amount;
        $diff_35241 = $diff_3351 - abs($sum35241);
        if ($sum35241 < 0 && $diff_3351 > abs($sum35241)) {
            $note = "$group. Hạch toán chuyển số dư từ 35241 sang 3351 (Nếu TK 35241 đang dư nợ và D457 > D454)";
            $diff_amount = abs($sum35241);
            self::transferringBalanceFrom35241To3351($export_departments, $diff_amount, $accounts, $group, $note);
            if ($diff_35241 > 0) {
                $note = "$group. Hạch toán đối trừ trên TK 3351 (Nếu đã hạch toán 7.1 và D458 > 0 )";
                foreach ($export_departments as $department) {
                    // nhân viên
                    foreach ($department->employees as $e) {
                        $amount = $diff_35241 * ($department->commission_sale_percent / 100) * ($department->month_employee_percent / 100) * ($e['commission_sale_percent'] / 100);
                        // Dự phòng phải trả
                        AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [6411],
                            [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);

                        // Chi phí phải trả
                        AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [3351],
                            [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                    }
                    // trưởng bộ phận
                    foreach ($department->employees as $e) {
                        $manager_part = $e->employee->info->part->part_lead ?? null;
                        if ($manager_part) {
                            $amount = $diff_35241 * ($department->commission_sale_percent / 100) * ($department->month_part_lead_percent / 100) * ($e['commission_sale_percent'] / 100);
                            // Dự phòng phải trả
                            AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT,
                                [6411],
                                [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);

                            // Chi phí phải trả
                            AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [3351],
                                [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                        }
                    }
                    // trưởng phòng
                    $manager_department = self::getManagerDepartment($department);
                    if ($manager_department) {
                        $amount = $diff_35241 * ($department->commission_sale_percent / 100) * ($department->month_department_lead_percent / 100);
                        // Dự phòng phải trả
                        AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [6411],
                            [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);

                        // Chi phí phải trả
                        AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [3351],
                            [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                    }
                }
            }
        } elseif ($sum35241 < 0 && $diff_3351 < abs($sum35241)) {
            $note = "$group. Hạch toán chuyển số dư từ 35241 sang 3351 (Nếu TK 35241 đang dư nợ và D457 < D454)";
            $diff_amount = abs($diff_3351);
            self::transferringBalanceFrom35241To3351($export_departments, $diff_amount, $accounts, $group, $note);
        } elseif ($sum35241 > 0) {
            $note = "$group. Hạch toán đối trừ trên TK 3351 (Nếu TK 35241 đang dư có)";
            foreach ($export_departments as $department) {
                // nhân viên
                foreach ($department->employees as $e) {
                    $total = 0;
                    $rate = ($department->commission_sale_percent / 100) * ($department->month_employee_percent / 100) * ($e['commission_sale_percent'] / 100);
                    // Dự phòng phải trả
                    $amount = abs($sum35241) * $rate;
                    $total += $amount;
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);

                    // Chi phí phải trả
                    $amount = abs($diff_3351) * $rate;
                    $total += $amount;
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);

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
                        $amount = abs($sum35241) * $rate;
                        $total += $amount;
                        AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                            [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);

                        // Chi phí phải trả
                        $amount = abs($diff_3351) * $rate;
                        $total += $amount;
                        AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [6411],
                            [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);

                        // Chi phí nhân viên
                        AccountDetail::createDataSaveDept($accounts, 6411, $total, AccountDetail::TYPE_HAS,
                            [35241, 3351],
                            ['group' => $group], $note);
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $total = 0;
                    $rate = ($department->commission_sale_percent / 100) * ($department->month_department_lead_percent / 100);
                    // Dự phòng phải trả
                    $amount = abs($sum35241) * $rate;
                    $total += $amount;
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);

                    // Chi phí phải trả
                    $amount = abs($diff_3351) * $rate;
                    $total += $amount;
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);

                    // Chi phí nhân viên
                    AccountDetail::createDataSaveDept($accounts, 6411, $total, AccountDetail::TYPE_HAS, [35241, 3351],
                        ['group' => $group], $note);
                }
            }
        }
    }

    /**
     * @param $departments
     * @param $diff_amount
     * @param $accounts
     * @param $group
     * @param $note
     * @return void
     */
    public static function transferringBalanceFrom35241To3351($departments, $diff_amount, &$accounts, &$group, $note)
    {
        $works = Work::getByCode();
        foreach ($departments as $department) {
            // nhân viên
            foreach ($department->employees as $e) {
                $amount = $diff_amount * ($department->commission_sale_percent / 100) * ($department->month_employee_percent / 100) * ($e['commission_sale_percent'] / 100);
                // Dự phòng phải trả
                AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [35241],
                    [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);

                // Chi phí phải trả
                AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_HAS, [3351],
                    [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
            }
            // trưởng bộ phận
            foreach ($department->employees as $e) {
                $manager_part = $e->employee->info->part->part_lead ?? null;
                if ($manager_part) {
                    $amount = $diff_amount * ($department->commission_sale_percent / 100) * ($department->month_part_lead_percent / 100) * ($e['commission_sale_percent'] / 100);
                    // Dự phòng phải trả
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [35241],
                        [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);

                    // Chi phí phải trả
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_HAS, [3351],
                        [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
                }
            }
            // trưởng phòng
            $manager_department = self::getManagerDepartment($department);
            if ($manager_department) {
                $amount = $diff_amount * ($department->commission_sale_percent / 100) * ($department->month_department_lead_percent / 100);
                // Dự phòng phải trả
                AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [35241],
                    [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);

                // Chi phí phải trả
                AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_HAS, [3351],
                    [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNST'], 'group' => $group], $note);
            }
        }
    }

    /**
     * Hạch toán thưởng năng suất quý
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
        $works = Work::getByCode();
        foreach ($export_departments as $k => $department) {
            if (!floatval($support_accounting_departments[$k]['after_commission_percent'])) {
                $note = "$group. Hạch toán thưởng năng suất quý - theo dự toán % hoa hồng quý là 0%";
                // nhân viên
                $after_settlement_employee_amount = $settlement_departments[$k]->after_settlement_employee_amount;
                foreach ($department->employees as $e) {
                    $amount = $after_settlement_employee_amount * $e['commission_sale_percent'] / 100;
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [3351],
                        ['group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [6411],
                        [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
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
                            [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $amount = $settlement_departments[$k]->after_settlement_department_lead_amount;
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [3351],
                        ['group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [6411],
                        [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
                }
            } else {
                $note = "$group. Hạch toán thưởng năng suất quý (+)";
                // nhân viên
                $after_settlement_employee_amount = $settlement_departments[$k]->after_settlement_employee_amount;
                foreach ($department->employees as $e) {
                    $amount = $after_settlement_employee_amount * $e['commission_sale_percent'] / 100;
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                        [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                        [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
                }
                // trưởng bộ phận
                $after_settlement_part_lead_amount = $settlement_departments[$k]->after_settlement_part_lead_amount;
                foreach ($department->employees as $e) {
                    $manager_part = $e->employee->info->part->part_lead ?? null;
                    if ($manager_part) {
                        $amount = $after_settlement_part_lead_amount * $e['commission_sale_percent'] / 100;
                        AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                            [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
                        AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                            [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $amount = $settlement_departments[$k]->after_settlement_department_lead_amount;
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [3351],
                        [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [35241],
                        [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
                }
            }
        }

        foreach ($export_departments as $k => $department) {
            $settlement_amount = $department->after_commission_percent * $department->commission_sale / 100;
            $support_amount = $support_accounting_departments[$k]['after_commission_percent'] * $support_accounting_departments[$k]['commission_sale'] / 100;
            $annex_amount = $annex_departments[$k]->after_commission_percent * $annex_departments[$k]->commission_sale / 100;

            if ($settlement_amount - $support_amount + $annex_amount < 0) {
                $note = "$group. Hạch toán thưởng năng suất quý (-)";
                // nhân viên
                $diff_employee_amount = abs($department->after_settlement_employee_amount - $support_accounting_departments[$k]['after_settlement_employee_amount'] + $annex_departments[$k]->after_settlement_employee_amount);
                foreach ($department->employees as $e) {
                    $amount = $diff_employee_amount * $e['commission_sale_percent'] / 100;
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [35241],
                        ['group' => $group], $note);
                }
                // trưởng bộ phận
                $diff_part_amount = abs($department->after_settlement_part_lead_amount - $support_accounting_departments[$k]['after_settlement_part_lead_amount'] + $annex_departments[$k]->after_settlement_part_lead_amount);
                foreach ($department->employees as $e) {
                    $manager_part = $e->employee->info->part->part_lead ?? null;
                    if ($manager_part) {
                        $amount = $diff_part_amount * $e['commission_sale_percent'] / 100;
                        AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                            [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
                        AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [35241],
                            ['group' => $group], $note);
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $amount = abs($department->after_settlement_department_lead_amount - $support_accounting_departments[$k]['after_settlement_department_lead_amount'] + $annex_departments[$k]->after_settlement_department_lead_amount);
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT, [6411],
                        [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_HAS, [35241],
                        ['group' => $group], $note);
                }
            } elseif ($settlement_amount - $support_amount + $annex_amount > 0) {
                $note = "$group. Hạch toán thưởng năng suất quý (+)";
                // nhân viên
                $diff_employee_amount = abs($department->after_settlement_employee_amount - $support_accounting_departments[$k]['after_settlement_employee_amount'] + $annex_departments[$k]->after_settlement_employee_amount);
                foreach ($department->employees as $e) {
                    $amount = $diff_employee_amount * $e['commission_sale_percent'] / 100;
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [35241],
                        ['group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_HAS, [6411],
                        [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
                }
                // trưởng bộ phận
                $diff_part_amount = abs($department->after_settlement_part_lead_amount - $support_accounting_departments[$k]['after_settlement_part_lead_amount'] + $annex_departments[$k]->after_settlement_part_lead_amount);
                foreach ($department->employees as $e) {
                    $manager_part = $e->employee->info->part->part_lead ?? null;
                    if ($manager_part) {
                        $amount = $diff_part_amount * $e['commission_sale_percent'] / 100;
                        AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [35241],
                            ['group' => $group], $note);
                        AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_HAS, [6411],
                            [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $amount = abs($department->after_settlement_department_lead_amount - $support_accounting_departments[$k]['after_settlement_department_lead_amount'] + $annex_departments[$k]->after_settlement_department_lead_amount);
                    AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [35241],
                        ['group' => $group], $note);
                    AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_HAS, [6411],
                        [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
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
        $works = Work::getByCode();
        $note = "$group. Hạch toán tiền lãi";
        // nhân viên
        foreach ($employees as $employee) {
            $amount = $amount_interest * $department_main->diff_employee_percent / 100 * $employee['commission_sale_percent'] / 100;
            AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [515],
                [Employee::class => $employee['employee_id'], 'employee_department_id' => $department_main->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
        }
        // trưởng bộ phận
        foreach ($employees as $employee) {
            $manager_part = $employee->employee->info->part->part_lead ?? null;
            if ($manager_part) {
                $amount = $amount_interest * $department_main->diff_part_lead_percent / 100 * $employee['commission_sale_percent'] / 100;
                AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [515],
                    [Employee::class => $employee['employee_id'], 'employee_department_id' => $department_main->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
            }
        }

        // trưởng phòng
        $manager_department = self::getManagerDepartment($department_main);
        if ($manager_department) {
            $amount = abs($amount_interest * $department_main->diff_department_lead_percent / 100);
            AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [515],
                [Employee::class => $manager_department->id, 'employee_department_id' => $department_main->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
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
    public static function riskFundAmount(
        &$accounts,
        $export_departments,
        $annex_departments,
        $support_accounting_departments,
        &$group
    )
    {
        $works = Work::getByCode();
        foreach ($export_departments as $k => $department) {
            $diff_amount = round($department->risk_fund_amount - $support_accounting_departments[$k]['risk_fund_amount'] + $annex_departments[$k]->risk_fund_amount);
            if ($diff_amount < 0) {
                $note = "$group. Hạch toán quỹ rủi ro (-)";
                AccountDetail::createDataSaveDept($accounts, 35241, abs($diff_amount), AccountDetail::TYPE_DEPT, [6411],
                    [
                        Department::class => $department->department_id ?: $department->objectable_id,
                        Work::class => $works['RRP'],
                        'group' => $group
                    ], $note);
                AccountDetail::createDataSaveDept($accounts, 6411, abs($diff_amount), AccountDetail::TYPE_HAS, [35241],
                    ['group' => $group], $note);
            } elseif ($diff_amount > 0) {
                $note = "$group. Hạch toán quỹ rủi ro (+)";
                AccountDetail::createDataSaveDept($accounts, 6411, abs($diff_amount), AccountDetail::TYPE_DEPT, [35241],
                    ['group' => $group], $note);
                AccountDetail::createDataSaveDept($accounts, 35241, abs($diff_amount), AccountDetail::TYPE_HAS, [6411],
                    [
                        Department::class => $department->department_id ?: $department->objectable_id,
                        Work::class => $works['RRP'],
                        'group' => $group
                    ],
                    $note
                );
            }
        }
        $group += 1;
    }

    /**
     * @param $settlement_contract
     * @param $settlement_departments
     * @param $accounts
     * @param $group
     * @return void
     */
    public static function importSellReturn(
        $settlement_contract,
        $settlement_departments,
        &$accounts,
        &$group
    )
    {
        $works = Work::getByCode();
        $note = "$group. Hạch toán nhập trả lại";
        foreach ($settlement_departments as $k => $department) {
            if (100 != intval($department->receive_percent)) {
                $employees = $department['employees'];
                $remain_receive_percent = 100 - $department->receive_percent;
                foreach ($employees as $employee) {
                    $account_detail = AccountDetail::query()
                        ->where([
                            'identify_number' => 35241,
                            'work_id' => $works['TNSQ'],
                            'contractable_type' => $settlement_contract->contractable_type,
                            'contractable_id' => $settlement_contract->contractable_id,
                            'type' => 1,
                            'invoiceable_type' => ProductImport::class,
                            'employee_id' => $employee['employee_id']
                        ])->first();
                    if ($account_detail) {
                        $amount = $account_detail->money_value_exchange * $remain_receive_percent / 100;
                        AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [35241],
                            ['group' => $group], $note);
                        AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_HAS, [6411],
                            [Employee::class => $employee['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
                    }

                    $manager_part = $employee->employee->info->part->part_lead ?? null;
                    if ($manager_part) {
                        $account_detail = AccountDetail::query()
                            ->where([
                                'identify_number' => 35241,
                                'work_id' => $works['TNSQ'],
                                'contractable_type' => $settlement_contract->contractable_type,
                                'contractable_id' => $settlement_contract->contractable_id,
                                'type' => 1,
                                'invoiceable_type' => ProductImport::class,
                                'employee_id' => $manager_part->id
                            ])->first();
                        if ($account_detail) {
                            $amount = $account_detail->money_value_exchange * $remain_receive_percent / 100;
                            AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT,
                                [35241],
                                ['group' => $group], $note);
                            AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_HAS,
                                [6411],
                                [Employee::class => $manager_part->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
                        }
                    }
                }

                // trưởng phòng
                $manager_department = self::getManagerDepartment($department);
                if ($manager_department) {
                    $account_detail = AccountDetail::query()
                        ->where([
                            'identify_number' => 35241,
                            'work_id' => $works['TNSQ'],
                            'contractable_type' => $settlement_contract->contractable_type,
                            'contractable_id' => $settlement_contract->contractable_id,
                            'type' => 1,
                            'invoiceable_type' => ProductImport::class,
                            'employee_id' => $manager_department->id
                        ])->first();
                    if ($account_detail) {
                        $amount = $account_detail->money_value_exchange * $remain_receive_percent / 100;
                        AccountDetail::createDataSaveDept($accounts, 6411, $amount, AccountDetail::TYPE_DEPT, [35241],
                            ['group' => $group], $note);
                        AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_HAS, [6411],
                            [Employee::class => $manager_department->id, 'employee_department_id' => $department->department_id, Work::class => $works['TNSQ'], 'group' => $group], $note);
                    }
                }
            }
        }
        $group += 1;
    }

    /**
     * @param $settlement_contract
     * @param $support_accounting
     * @param $settlement_data
     * @param $accounts
     * @param $employee_id
     * @param $group
     * @return void
     */
    public static function deliveryAccounting(
        $settlement_contract,
        $support_accounting,
        $settlement_data,
        &$accounts,
        $employee_id,
        &$group
    )
    {
        $works = Work::getByCode();
        $note = "$group. Hạch toán tiền vận chuyển";
        $amount = self::getAmountDelivery($settlement_contract->contractable_id, 148);
        $addition_annexes = $settlement_contract->contractable->addition_annexes;
        foreach ($addition_annexes as $addition_annex) {
            $amount += self::getAmountDelivery($addition_annex->id, 148);
        }
        if ($amount) {
            AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_DEPT, [35241],
                [Employee::class => $employee_id, 'employee_department_id' => $settlement_contract->department_id, Work::class => $works['TVC'], 'group' => $group], $note);
            AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_HAS, [3351],
                [Employee::class => $employee_id, 'employee_department_id' => $settlement_contract->department_id, Work::class => $works['TVC'], 'group' => $group], $note);
            $amount = $settlement_data['before_vat_delivery_cost'];
        } else {
            $amount = self::getAmountDelivery($settlement_contract->contractable_id, 230);
            $addition_annexes = $settlement_contract->contractable->addition_annexes;
            foreach ($addition_annexes as $addition_annex) {
                $amount += self::getAmountDelivery($addition_annex->id, 148);
            }
            $amount = $settlement_data['before_vat_delivery_cost'] - $amount;
        }

        AccountDetail::createDataSaveDept($accounts, 5211, $amount, AccountDetail::TYPE_DEPT, [3351],
            [Employee::class => $employee_id, 'employee_department_id' => $settlement_contract->department_id, 'group' => $group], $note);
        AccountDetail::createDataSaveDept($accounts, 3351, $amount, AccountDetail::TYPE_HAS, [5211],
            [Employee::class => $employee_id, 'employee_department_id' => $settlement_contract->department_id, Work::class => $works['TVC'], 'group' => $group], $note);

        $group += 1;
    }

    /**
     * @param $settlement_contract
     * @param $departments
     * @param $identify_number
     * @param $type
     * @param $accounts
     * @param $employee_id
     * @param $group
     * @return void
     */
    public static function salesDivisionAccounting(
        $settlement_contract,
        $departments,
        $identify_number,
        $type,
        &$accounts,
        $employee_id,
        &$group
    )
    {
        $note = "$group. Hạch toán phân chia doanh số cho những người tham gia hợp đồng theo TK: $identify_number";
        $workRows = AccountDetail::query()
            ->select([
                'work_id',
                DB::raw('SUM(CASE WHEN type = 1 THEN money_value_exchange ELSE 0 END) as sum_amount_debt'),
                DB::raw('SUM(CASE WHEN type = 2 THEN money_value_exchange ELSE 0 END) as sum_amount_has')
            ])
            ->where([
                "contractable_id" => $settlement_contract->contractable_id,
                "contractable_type" => $settlement_contract->contractable_type,
                'identify_number' => $identify_number
            ])->groupBy('work_id')->get();
        foreach ($workRows as $workRow) {
            if ($type == AccountDetail::TYPE_DEPT) {
                $sum_amount = $workRow->sum_amount_debt - $workRow->sum_amount_has;
            } else {
                $sum_amount = $workRow->sum_amount_has - $workRow->sum_amount_debt;
            }
            $total = 0;
            $rows = [];
            foreach ($departments as $department) {
                foreach ($department->employees as $e) {
                    if ($e['employee_id'] != $employee_id) {
                        $amount = $sum_amount * ($department->commission_sale_percent / 100) * ($e['commission_sale_percent'] / 100);
                        $total += $amount;
                        AccountDetail::createDataSaveDept($rows, $identify_number, $amount,
                            $type,
                            [$identify_number],
                            [Employee::class => $e['employee_id'], 'employee_department_id' => $department->department_id, Work::class => $workRow->work_id, 'group' => $group], $note);
                    }
                }
            }
            if ($total) {
                $row = [];
                AccountDetail::createDataSaveDept($row, $identify_number, $total,
                    $type == AccountDetail::TYPE_HAS ? AccountDetail::TYPE_DEPT : AccountDetail::TYPE_HAS,
                    [$identify_number],
                    [Employee::class => $employee_id, 'employee_department_id' => $settlement_contract->department_id, Work::class => $workRow->work_id, 'group' => $group], $note);
                array_unshift($rows, $row[0]);
            }
            $accounts = array_merge($accounts, $rows);
        }

        $group += 1;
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
     * @param $settlement_contract
     * @param $identify_number
     * @param $accounts
     * @param $group
     * @param null $employee_id
     * @param array $employees
     * @param array $works
     * @return void
     */
    public static function afterSettlementAccounting(
        $settlement_contract,
        $identify_number,
        &$accounts,
        &$group,
        $employee_id = null,
        array $employees = [],
        array $works = [],
        $department_ids
    )
    {
        if (count($employees)) {
            foreach ($employees as $employee) {
                foreach ($works as $work_id) {
                    $object = [Employee::class => $employee_id, 'employee_department_id' => $department_ids[$employee_id] ?? null, 'group' => $group];
                    if ($identify_number == 5211) {
                        $object[Work::class] = $work_id;
                    }
                    $amount = self::getDebt($settlement_contract, $work_id, $employee);
                    if ($amount > 0) {
                        $object = [Employee::class => $employee_id, 'employee_department_id' => $department_ids[$employee_id] ?? null, 'group' => $group];
                        AccountDetail::createDataSaveDept($accounts, $identify_number, $amount,
                            AccountDetail::TYPE_DEPT, [35241],
                            $object,
                            $group . '. Hạch toán nếu sau quyết toán tài khoản 35241 còn số dư nợ: ' . $work_id);
                        AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_HAS,
                            [$identify_number],
                            [Employee::class => $employee, 'employee_department_id' => $department_ids[$employee], Work::class => $work_id, 'group' => $group],
                            $group . '. Hạch toán nếu sau quyết toán tài khoản 35241 còn số dư nợ: ' . $work_id);
                    } else {
                        $amount = abs($amount);
                        AccountDetail::createDataSaveDept($accounts, 35241, $amount, AccountDetail::TYPE_DEPT,
                            [$identify_number],
                            [Employee::class => $employee, 'employee_department_id' => $department_ids[$employee], Work::class => $work_id, 'group' => $group],
                            $group . '. Hạch toán nếu sau quyết toán tài khoản 35241 còn số dư có: ' . $work_id);
                        AccountDetail::createDataSaveDept($accounts, $identify_number, $amount, AccountDetail::TYPE_HAS,
                            [35241],
                            $object,
                            $group . '. Hạch toán nếu sau quyết toán tài khoản 35241 còn số dư có: ' . $work_id);
                    }
                }
            }
        }
        $group += 1;
    }

    /**
     * @param $settlement_contract
     * @param $employee_id
     * @param $work_id
     * @return int|mixed
     */
    public static function getDebt($settlement_contract, $work_id, $employee_id = null)
    {
        $conditions = [
            "contractable_id" => $settlement_contract->contractable_id,
            "contractable_type" => $settlement_contract->contractable_type,
            'identify_number' => 35241,
            'work_id' => $work_id
        ];
        if ($employee_id) {
            $conditions['employee_id'] = $employee_id;
        }
        $sum_amount_debt = AccountDetail::query()
            ->where(array_merge($conditions, ['type' => 1]))
            ->sum('money_value_exchange');


        $sum_amount_has = AccountDetail::query()
            ->where(array_merge($conditions, ['type' => 2]))
            ->sum('money_value_exchange');

        return $sum_amount_debt - $sum_amount_has;
    }


}

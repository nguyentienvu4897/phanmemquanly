<?php

namespace App\Services\PrintTemplate;

use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;
use App\Quotation;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class CommissionMonthEmployeePrint
{
    public $total = [];

    public function getTable($request)
    {
        $data = $this->getData($request);
        $total = $this->total;

        $table = '';

        $table = $table . '<tr>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black" colspan="4">Tổng cộng</td>';
        $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($total['revenue_contract'] != 0 ? formatCurrency($total['revenue_contract']) : '-') . '</td>';
        $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($total['commission_month'] != 0 ? formatCurrency($total['commission_month']) : '-') . '</td>';


        foreach ($data as $index => $item) {
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  str_replace('&', ' &amp; ', $item['department_name'] ) . '</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($item['revenue_contract'] != 0 ? formatCurrency($item['revenue_contract']) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($item['commission_month'] != 0 ? formatCurrency($item['commission_month']) : '-') . '</td>';
            $table = $table . '</tr>';

            if(@$item['employees'] && count($item['employees']) > 0) {
                foreach ($item['employees'] as $i => $employee) {
                    $table = $table . '<tr>';
                    $table = $table . '<td style="text-align: center; border: 1px solid black">' .($index + 1).'.'.($i+1). '</td>';
                    $table = $table . '<td style="text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ',  $employee['employee_code']. ' - '. $employee['employee_name'] ) . '</td>';
                    $table = $table . '<td style="text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ',  $employee['employee_email'] ) . '</td>';
                    $table = $table . '<td style="text-align: left; border: 1px solid black">' . ($employee['employee_ssn']) . '</td>';
                    $table = $table . '<td style="text-align: right; border: 1px solid black">' . ($employee['revenue_contract'] != 0 ? formatCurrency($employee['revenue_contract']) : '-') . '</td>';
                    $table = $table . '<td style="text-align: right; border: 1px solid black">' . ($employee['commission_month'] != 0 ? formatCurrency($employee['commission_month']) : '-') . '</td>';
                    $table = $table . '</tr>';

                }
            }

        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Nhân viên</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Email</b></td>
                <td style="text-align: center; width: 80px; border: 1px solid black"><b>SSN</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>DS xuất hàng</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Hoa hồng tháng</b></td>
            </tr>

            ' . $table . '

            </tbody>
        </table>';

        return $result;
    }

    public function getTable4Excel($request)
    {
        $data = $this->getData($request);
        $total = $this->total;

        $table = '';

        $table = $table . '<tr>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black" colspan="4">Tổng cộng</td>';
        $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($total['revenue_contract'] != 0 ? ($total['revenue_contract']) : '-') . '</td>';
        $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($total['commission_month'] != 0 ? ($total['commission_month']) : '-') . '</td>';


        foreach ($data as $index => $item) {
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  str_replace('&', ' &amp; ', $item['department_name'] ) . '</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($item['revenue_contract'] != 0 ? $item['revenue_contract'] : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($item['commission_month'] != 0 ? $item['commission_month'] : '-') . '</td>';
            $table = $table . '</tr>';

            if(@$item['employees'] && count($item['employees']) > 0) {
                foreach ($item['employees'] as $i => $employee) {
                    $table = $table . '<tr>';
                    $table = $table . '<td style="text-align: center; border: 1px solid black">' .($index + 1).'.'.($i+1). '</td>';
                    $table = $table . '<td style="text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ',  $employee['employee_code']. ' - '. $employee['employee_name'] ) . '</td>';
                    $table = $table . '<td style="text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ',  $employee['employee_email'] ) . '</td>';
                    $table = $table . '<td style="text-align: left; border: 1px solid black">' . ($employee['employee_ssn']) . '</td>';
                    $table = $table . '<td style="text-align: right; border: 1px solid black">' . ($employee['revenue_contract'] != 0 ? $employee['revenue_contract'] : '-') . '</td>';
                    $table = $table . '<td style="text-align: right; border: 1px solid black">' . ($employee['commission_month'] != 0 ? $employee['commission_month'] : '-') . '</td>';
                    $table = $table . '</tr>';

                }
            }

        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Nhân viên</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Email</b></td>
                <td style="text-align: center; width: 80px; border: 1px solid black"><b>SSN</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>DS xuất hàng</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Hoa hồng tháng</b></td>
            </tr>

            ' . $table . '

            </tbody>
        </table>';

        $countRecord = $data->sum(function ($item) {
                return count($item['employees']);
        });

        return [$result, $countRecord + $data->count()];
    }

    public function getData($request) {
        $reload = $request->reload;
        $minute_cache = 5;

        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của bộ phận'),
        ];

        $data_contracts = AccountDetail::getCommissionEmployee($request, $permissions, 'contract_employee');
        $data_invoices = AccountDetail::getCommissionEmployee($request, $permissions, 'invoice_employee');
        $data_bills = AccountDetail::getCommissionEmployee($request, $permissions, 'bill_employee');

        $revenue_contracts = Cache::get('revenue_contracts');
        if ($reload == 'true' || !$revenue_contracts) {
            $revenue_contracts = AccountDetail::getRevenueContract($request, $permissions);
            Cache::put('revenue_contracts', $revenue_contracts, now()->addMinutes($minute_cache));
        }

        $revenue_invoices = AccountDetail::getRevenueContract($request, $permissions, 'invoice_employee_revenue');
        $revenue_bills = AccountDetail::getRevenueContract($request, $permissions, 'bill_employee_revenue');

        $contracts = AccountDetail::getEmployeeCommissionContracts($request, $permissions, 'query');
        $rule_contracts = AccountDetail::getEmployeeCommissionRuleContracts($request, $permissions, 'query');
        $collections = $contracts->union($rule_contracts)->get()->unique('key_group');


        $params = compact([
            'data_contracts',
            'data_invoices',
            'data_bills',
            'revenue_contracts',
            'revenue_invoices',
            'revenue_bills'
        ]);

        $commission_month_employees = Cache::get('commission_month_employees');
        if ($reload == 'true' || !$commission_month_employees) {
            $commission_month_employees = AccountDetail::getCommissionMonthEmployee($request, $permissions);
            Cache::put('commission_month_employees', $commission_month_employees, now()->addMinutes($minute_cache));
        }

        $departments = [];
        $summary_departments = Cache::get('summary_departments');
        $result['total'] = Cache::get('total');
        if ($reload == 'true' || !$result['total'] || !$summary_departments || !$departments) {
            $summary_departments = [];
            $total_revenue_contract = 0;
            $total_commission_month = 0;
            foreach ($collections as $key => $item) {
                if ($item->contract_type == 3) {
                    $data_invoice = $data_invoices[$item->key_group] ?? null;
                    $data_bill = $data_bills[$item->key_group] ?? null;
                    $commission_month = ($data_invoice['has_335_month'] ?? 0) + ($data_bill['has_335_month'] ?? 0);
                    if ($commission_month <= 0) {
                        $collections->forget($key);
                        continue;
                    }
                    $revenue_invoice = $revenue_invoices[$item->key_group] ?? null;
                    $revenue_bill = $revenue_bills[$item->key_group] ?? null;
                    $revenue_contract = ($revenue_invoice['revenue_contract'] ?? 0) + ($revenue_bill['revenue_contract'] ?? 0);
                    $total_revenue_contract += $revenue_contract;
                    $total_commission_month += $commission_month;
                } else {
                    $data_contract = $data_contracts[$item->key_group] ?? null;
                    $commission_month = $data_contract['has_335_month'] ?? 0;
                    if ($commission_month <= 0) {
                        $collections->forget($key);
                        continue;
                    }
                    $data_revenue_contract = $revenue_contracts[$item->key_group] ?? null;
                    $revenue_contract = $data_revenue_contract['revenue_contract'] ?? 0;
                    $total_revenue_contract += $revenue_contract;
                    $total_commission_month += $commission_month;
                }

                // tinh index
                if (!isset($summary_departments[$item->department_id])) {
                    $summary_departments[$item->department_id] = [
                        'index' => count($summary_departments) + 1,
                        'employees' => []
                    ];
                }
                $summary_employees = $summary_departments[$item->department_id]['employees'];
                if (!isset($summary_employees[$item->employee_id])) {
                    $summary_employees[$item->employee_id] = [
                        'index' => count($summary_employees) + 1,
                    ];
                }
                $summary_departments[$item->department_id]['employees'] = $summary_employees;

                // render data
                if (!isset($departments[$item->department_id])) {
                    $departments[$item->department_id] = [
                        'index' => $summary_departments[$item->department_id]['index'] ?? 0,
                        'department_id' =>  $item->department_id,
                        'department_name' => $item->department_name,
                        'commission_month' => $commission_month ?? 0,
                        'revenue_contract' => $revenue_contract ?? 0,
                        'employees' => []
                    ];
                } else {
                    $departments[$item->department_id]['commission_month'] += $commission_month;
                    $departments[$item->department_id]['revenue_contract'] += $revenue_contract;
                }

                if (!isset($departments[$item->department_id]['employees'][$item->employee_id])) {
                    $departments[$item->department_id]['employees'][$item->employee_id] = [
                        'index' => $summary_departments[$item->department_id]['employees'][$item->employee_id]['index'] ?? 0,
                        'employee_id' =>  $item->employee_id,
                        'employee_name' => $item->employee_name,
                        'employee_code' => $item->employee_code,
                        'employee_ssn' => $item->employee_ssn,
                        'employee_email' => $item->employee_email,
                        'commission_month' => $commission_month ?? 0,
                        'revenue_contract' => $revenue_contract ?? 0
                    ];
                } else {
                    $departments[$item->department_id]['employees'][$item->employee_id]['commission_month'] += $commission_month;
                    $departments[$item->department_id]['employees'][$item->employee_id]['revenue_contract'] += $revenue_contract;
                }

            }

            foreach ($departments as $key => $department) {
                $departments[$key]['employees'] = array_values($department['employees']);
            }

            $departments = collect(array_values($departments));

            $result['total'] = [
                'revenue_contract' => $total_revenue_contract,
                'commission_month' => $total_commission_month
            ];
            Cache::put('total', $result['total'], now()->addMinutes($minute_cache));
            Cache::put('summary_departments', $summary_departments, now()->addMinutes($minute_cache));
            Cache::put('departments', $departments, now()->addMinutes($minute_cache));
        }

        $this->total = $result['total'];
        return $departments;
    }

}

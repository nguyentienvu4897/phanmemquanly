<?php

namespace App\Services\PrintTemplate;

use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;
use App\Model\Sale\SupportAccountingEmployee;
use App\Quotation;
use App\Services\Reports\RevenueCommissionService;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class RevenueCommissionPrint
{
    public $total = [];

    public function getTable($request)
    {
        $result = $this->getData($request);
        $data = $result['data'];
        $total = $result['total'];

        $table = '';

        if(count($total)) {
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black" colspan="3">Tổng cộng</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($total['commission_month'] != 0 ? formatCurrency($total['commission_month']) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($total['commission_quarter'] != 0 ? formatCurrency($total['commission_quarter']) : '-') . '</td>';
        }

        foreach ($data as $index => $item) {
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  str_replace('&', ' &amp; ', $item['department_name'] ) . '('.$item['qty'].')'.'</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($item['commission_month'] != 0 ? formatCurrency($item['commission_month']) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($item['commission_month'] != 0 ? formatCurrency($item['commission_month']) : '-') . '</td>';
            $table = $table . '</tr>';

            if(@$item['employees'] && count($item['employees']) > 0) {
                foreach ($item['employees'] as $i => $employee) {
                    $table = $table . '<tr>';
                    $table = $table . '<td style="text-align: center; border: 1px solid black">' .($index + 1).'.'.($i+1). '</td>';
                    $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' . str_replace('&', ' &amp; ',  $employee['employee_code']. ' - '. $employee['employee_name'] ) . '('.$employee['qty'].')'.'</td>';
                    $table = $table . '<td style="text-align: left; border: 1px solid black">-</td>';
                    $table = $table . '<td style="text-align: right; border: 1px solid black">' . ($employee['commission_month'] != 0 ? formatCurrency($employee['commission_month']) : '-') . '</td>';
                    $table = $table . '<td style="text-align: right; border: 1px solid black">' . ($employee['commission_quarter'] != 0 ? formatCurrency($employee['commission_quarter']) : '-') . '</td>';
                    $table = $table . '</tr>';


                    if(@$employee['contracts'] && count($employee['contracts']) > 0) {
                        foreach ($employee['contracts'] as $idx => $contract) {
                            $table = $table . '<tr>';
                            $table = $table . '<td style="text-align: center; border: 1px solid black">' .($index + 1).'.'.($i + 1).'.'.($idx+1). '</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black">' .$contract['contract_code']. '</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black">' .$contract['customer_code'] .' - ' .$contract['customer_name']. '</td>';
                            $table = $table . '<td style="text-align: right; border: 1px solid black">' . ($contract['revenue_calculate_commission_month'] != 0 ? formatCurrency($contract['revenue_calculate_commission_month']) : '-') . '</td>';
                            $table = $table . '<td style="text-align: right; border: 1px solid black">' . ($contract['revenue_calculate_commission_quarter'] != 0 ? formatCurrency($contract['revenue_calculate_commission_quarter']) : '-') . '</td>';
                            $table = $table . '</tr>';


                        }
                    }

                }
            }

        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="text-align: center; width: 60px; border: 1px solid black"><b>Hợp đồng</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Khách hàng</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>DS tính hoa hồng tháng '.'('.(@$total['qty_month'] ? formatCurrency($total['qty_month']) : 0).')'.'</b></td>
                <td style="text-align: center; width: 80px; border: 1px solid black"><b>DS tính hoa hồng quý '.'('.(@$total['qty_quarter'] ? formatCurrency($total['qty_quarter']) : 0).')'.'</b></td>
            </tr>

            ' . $table . '

            </tbody>
        </table>';

        return $result;
    }

    public function getTable4Excel($request)
    {
        $result = $this->getData($request);
        $data = $result['data'];
        $total = $result['total'];
        $countContract = 0;
        $table = '';

        if(count($total)) {
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black" colspan="3">Tổng cộng</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($total['commission_month'] != 0 ? ($total['commission_month']) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($total['commission_quarter'] != 0 ? ($total['commission_quarter']) : '-') . '</td>';
        }

        foreach ($data as $index => $item) {
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  str_replace('&', ' &amp; ', $item['department_name'] ) . '('.$item['qty'].')'.'</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">-</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($item['commission_month'] != 0 ? ($item['commission_month']) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($item['commission_month'] != 0 ? ($item['commission_month']) : '-') . '</td>';
            $table = $table . '</tr>';

            if(@$item['employees'] && count($item['employees']) > 0) {
                foreach ($item['employees'] as $i => $employee) {
                    $table = $table . '<tr>';
                    $table = $table . '<td style="text-align: center; border: 1px solid black">' .($index + 1).'.'.($i+1). '</td>';
                    $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' . str_replace('&', ' &amp; ',  $employee['employee_code']. ' - '. $employee['employee_name'] ) . '('.$employee['qty'].')'.'</td>';
                    $table = $table . '<td style="text-align: left; border: 1px solid black">-</td>';
                    $table = $table . '<td style="text-align: right; border: 1px solid black">' . ($employee['commission_month'] != 0 ? ($employee['commission_month']) : '-') . '</td>';
                    $table = $table . '<td style="text-align: right; border: 1px solid black">' . ($employee['commission_quarter'] != 0 ? ($employee['commission_quarter']) : '-') . '</td>';
                    $table = $table . '</tr>';


                    if(@$employee['contracts'] && count($employee['contracts']) > 0) {
                        $countContract += count($employee['contracts']);
                        foreach ($employee['contracts'] as $idx => $contract) {
                            $table = $table . '<tr>';
                            $table = $table . '<td style="text-align: center; border: 1px solid black">' .($index + 1).'.'.($i + 1).'.'.($idx+1). '</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black">' .str_replace('&', ' &amp; ', $contract['contract_code']). '</td>';
                            $table = $table . '<td style="text-align: left; border: 1px solid black">' .str_replace('&', ' &amp; ', $contract['customer_code'].' - ' .$contract['customer_name'] ). '</td>';
                            $table = $table . '<td style="text-align: right; border: 1px solid black">' . ($contract['revenue_calculate_commission_month'] != 0 ? ($contract['revenue_calculate_commission_month']) : '-') . '</td>';
                            $table = $table . '<td style="text-align: right; border: 1px solid black">' . ($contract['revenue_calculate_commission_quarter'] != 0 ? ($contract['revenue_calculate_commission_quarter']) : '-') . '</td>';
                            $table = $table . '</tr>';


                        }
                    }

                }
            }

        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>STT</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Hợp đồng</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>Khách hàng</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>DS tính hoa hồng tháng '.'('.(@$total['qty_month'] ? formatCurrency($total['qty_month']) : 0).')'.'</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>DS tính hoa hồng quý '.'('.(@$total['qty_quarter'] ? formatCurrency($total['qty_quarter']) : 0).')'.'</b></td>
            </tr>

            ' . $table . '

            </tbody>
        </table>';


        $countRecord = $data->sum(function ($item) {
            return count($item['employees']);
        });

        return [$result, $data->count() + $countRecord + $countContract];
    }

    public function getData($request) {
        $reload = false;
        $minute_cache = 2;
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo doanh thu tính hoa hồng của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo doanh thu tính hoa hồng của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo doanh thu tính hoa hồng của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo doanh thu tính hoa hồng của bộ phận'),
        ];
        $revenue_contracts = Cache::get('revenue_contracts');
        if ($reload == 'true' || !$revenue_contracts) {
            $revenue_contracts = AccountDetail::getRevenueContract($request, $permissions);
            Cache::put('revenue_contracts', $revenue_contracts, now()->addMinutes($minute_cache));
        }
        $revenue_invoices = AccountDetail::getRevenueContract($request, $permissions, 'invoice_employee_revenue');
        $revenue_bills = AccountDetail::getRevenueContract($request, $permissions, 'bill_employee_revenue');

        $commission_contract_employees = Cache::get('commission_contract_employees');
        if ($reload == 'true' || !$commission_contract_employees) {
            $commission_contract_employees = AccountDetail::getCommissionEmployee($request, $permissions, 'contract_employee');
            Cache::put('commission_contract_employees', $commission_contract_employees, now()->addMinutes($minute_cache));
        }
        $commission_invoice_employees = AccountDetail::getCommissionEmployee($request, $permissions, 'invoice_employee');
        $commission_bill_employees = AccountDetail::getCommissionEmployee($request, $permissions, 'bill_employee');
        $support_accounting_employees = SupportAccountingEmployee::getForRevenueCommission();

        $collections = Cache::get('collections');
        if ($reload == 'true' || !$commission_contract_employees) {
            $contracts = AccountDetail::getEmployeeCommissionContracts($request, $permissions, 'query');
            $rule_contracts = AccountDetail::getEmployeeCommissionRuleContracts($request, $permissions, 'query');
            $collections = $contracts->union($rule_contracts)->get()->unique('key_group');
            Cache::put('collections', $collections, now()->addMinutes($minute_cache));
        }

        $params = compact([
            'revenue_contracts', 'revenue_invoices', 'revenue_bills',
            'commission_contract_employees', 'commission_invoice_employees', 'commission_bill_employees',
            'support_accounting_employees'
        ]);

        $service = new RevenueCommissionService($params);

        // tinh tong
        $summary = Cache::get('summary');
        $summary_department = Cache::get('summary_department');
        $summary_employee = Cache::get('summary_employee');
        $new_collections = Cache::get('new_collections');
        if ($reload == 'true' || !$summary || !$summary_department || !$summary_employee) {
            $summary = [];
            $summary_department = [];
            $summary_employee = [];
            list($summary, $summary_department, $summary_employee, $new_collections) = $service->summary($collections, $params);
            Cache::put('summary', $summary, now()->addMinutes($minute_cache));
            Cache::put('summary_department', $summary_department, now()->addMinutes($minute_cache));
            Cache::put('summary_employee', $summary_employee, now()->addMinutes($minute_cache));
            Cache::put('new_collections', $new_collections, now()->addMinutes($minute_cache));
        }

        $data = $service->renderRevenueCommission($new_collections, $summary_department, $summary_employee);
        $result['data'] = $data;
        $result['total'] = $summary;

        return $result;
    }

    
}

<?php

namespace App\Services\PrintTemplate;

use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Quotation;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class CommissionMonthEmployeeDetailPrint
{
    public $total = [];

    public function getTable($request)
    {
        list($data, $total) = $this->getData($request);

        $table = '';
        $table = $table . '<tr>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black" colspan="3">Tổng cộng</td>';
        $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($total['revenue_contract'] != 0 ? formatCurrency($total['revenue_contract']) : '-') . '</td>';
        $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($total['commission_month'] != 0 ? formatCurrency($total['commission_month']) : '-') . '</td>';

        foreach ($data as $index => $item) {
            $stringContractCode = $item->contract_code;
            if(@$item->export_link) {
                $stringContractCode .= '<br/>'. $item->export_code.'('.$item->export_requestable_code.')';
            }

            if(@$item->date_accounting) {
                $stringContractCode .= ' '.Carbon::parse($item->date_accounting)->format('d/m/Y');
            }

            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' . $stringContractCode  . '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .  str_replace('&', ' &amp; ', $item->customer_code . '-' . $item->customer_name) . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($item->revenue_contract != 0 ? formatCurrency($item->revenue_contract) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . ($item->commission_month != 0 ? formatCurrency($item->commission_month) : '-') . '</td>';
            $table = $table . '</tr>';

        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Hợp đồng</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Khách hàng</b></td>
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
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo hoa hồng tháng theo nhân viên của bộ phận'),
        ];

        $minute_cache = 5;
        $reload = $request->reload;

        $data_contracts = AccountDetail::getCommissionEmployee($request, $permissions, 'contract_employee');
        $data_invoices = AccountDetail::getCommissionEmployee($request, $permissions, 'invoice_employee');
        $data_bills = AccountDetail::getCommissionEmployee($request, $permissions, 'bill_employee');

        $revenue_contracts = AccountDetail::getRevenueContract($request, $permissions);
        $revenue_invoices = AccountDetail::getRevenueContract($request, $permissions, 'invoice_employee_revenue');
        $revenue_bills = AccountDetail::getRevenueContract($request, $permissions, 'bill_employee_revenue');

        $contracts = AccountDetail::getEmployeeCommissionContracts($request, $permissions, 'query');
        $rule_contracts = AccountDetail::getEmployeeCommissionRuleContracts($request, $permissions, 'query');
        $collections = $contracts->union($rule_contracts)->get()->unique('key_group');

        $data['total'] = Cache::get('total_detail');
        if ($reload == 'true' || !$data['total']) {
            $revenue_contract = 0;
            $commission_month = 0;
            foreach ($collections as $key => $item) {
                if ($item->contract_type == 3) {
                    $data_invoice = $data_invoices[$item->key_group] ?? null;
                    $data_bill = $data_bills[$item->key_group] ?? null;
                    $item_commission_month = ($data_invoice['has_335_month'] ?? 0) + ($data_bill['has_335_month'] ?? 0);
                    if ($item_commission_month <= 0) {
                        $collections->forget($key);
                        continue;
                    }
                    $revenue_invoice = $revenue_invoices[$item->key_bill] ?? null;
                    $revenue_bill = $revenue_bills[$item->key_bill] ?? null;
                    $revenue_contract += ($revenue_invoice['revenue_contract'] ?? 0) + ($revenue_bill['revenue_contract'] ?? 0);
                    $commission_month += $item_commission_month;
                } else {
                    $data_contract = $data_contracts[$item->key_group] ?? null;
                    $item_commission_month = $data_contract['commission_month'] ?? 0;
                    if ($item_commission_month <= 0) {
                        $collections->forget($key);
                        continue;
                    }
                    $data_revenue_contract = $revenue_contracts[$item->key_bill] ?? null;
                    $revenue_contract += $data_revenue_contract['revenue_contract'] ?? 0;
                    $commission_month += $item_commission_month;
                }

            }

            $data['total'] = [
                'revenue_contract' => $revenue_contract,
                'commission_month' => $commission_month,
            ];
            Cache::put('total_detail', $data['total'], now()->addMinutes($minute_cache));
        }

        foreach ($collections as $item) {
            if ($item->contract_type == 3) {
                $data_invoice = $data_invoices[$item->key_group] ?? null;
                $data_bill = $data_bills[$item->key_group] ?? null;
                $revenue_invoice = $revenue_invoices[$item->key_group] ?? null;
                $revenue_bill = $revenue_bills[$item->key_group] ?? null;
                $export_id = $item->billable_id ?? $item->invoiceable_id ?? null;
                $export_type = $item->billable_type ?? $item->invoiceable_type ?? null;

                if ($export_type == ProductExport::class) {
                    $export = ProductExport::query()->with(['parent'])->find($export_id);
                    $item->date_accounting = $export->approved_time;
                } else {
                    $export = BorrowSell::query()->with(['parent'])->find($export_id);
                    $item->date_accounting = $export->created_at;
                }
                $item->export_link = $export ? $export->link : null;
                $item->export_code = $export ? $export->code : null;
                $item->export_requestable_link = $export->parent->link;
                $item->export_requestable_code = $export->parent->code;

                $revenue_contract = ($revenue_invoice['revenue_contract'] ?? 0) + ($revenue_bill['revenue_contract'] ?? 0);
                $commission_month = ($data_invoice['has_335_month'] ?? 0) + ($data_bill['has_335_month'] ?? 0);
            } else {
                $data_contract = $data_contracts[$item->key_group] ?? null;
                $data_revenue_contract = $revenue_contracts[$item->key_group] ?? null;
                $revenue_contract = $data_revenue_contract['revenue_contract'] ?? 0;
                $commission_month = $data_contract['has_335_month'] ?? 0;
            }
            if ($item->contractable_type == Contract::class) {
                $contract = Contract::query()->with(['customer'])->find($item->contractable_id);
            } else if ($item->contractable_type == ServiceContract::class) {
                $contract = ServiceContract::query()->with(['customer'])->find($item->contractable_id);
            } else {
                $contract = ProjectContract::query()->with(['customer'])->find($item->contractable_id);
            }
            $item->contract_link = $contract->link;
            $item->contract_code = $contract->code;
            $item->customer_name = $contract->customer_name;
            $item->customer_code = $contract->customer->code;
            $item->revenue_contract = $revenue_contract;
            $item->commission_month = $commission_month;
        }

        return [$collections, $data['total']];
    }
}

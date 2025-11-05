<?php

namespace App\Services\PrintTemplate;

use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SettlementContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Quotation;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CommissionSettlementQuaterDetailPrint
{
    public $total = [];

    public function getTable($data)
    {
        $rows = '';
        foreach ($data['data'] as $index => $item) {
            $sum_commission = $item->commission_month + $item->commission_quarter;
            $total_income = $sum_commission + $item->commission_bonus_quarter + $item->diff_employee_amount + $item->delivery_money;
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: center;">'. ($index + 1) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;"><span style="color: #007bff">'. str_replace('&', ' &amp; ', $item->contractable_code). '</span><br><b>SQT:</b> '.str_replace('&', ' &amp; ', $item->settlement_code).'<br><b>KH:</b> '. str_replace('&', ' &amp; ', $item->customer_code) .' - '. str_replace('&', ' &amp; ', $item->customer_name). '</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->standard_month != 0 ? formatCurrency($item->standard_month) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->standard_quarter != 0 ? formatCurrency($item->standard_quarter) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->commission_month != 0 ? formatCurrency($item->commission_month) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->commission_quarter != 0 ? formatCurrency($item->commission_quarter) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($sum_commission != 0 ? formatCurrency($sum_commission) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->commission_bonus_quarter != 0 ? formatCurrency($item->commission_bonus_quarter) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->diff_employee_amount != 0 ? formatCurrency($item->diff_employee_amount) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->delivery_money != 0 ? formatCurrency($item->delivery_money) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($total_income != 0 ? formatCurrency($total_income) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->amount_interest != 0 ? formatCurrency($item->amount_interest) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->minus_overdue != 0 ? formatCurrency($item->minus_overdue) : '-') .'</td>';
            $rows .= '</tr>';
        }

        $total_sum_commission = $data['total']['commission_month'] + $data['total']['commission_quarter'];
        $total_total_income = $total_sum_commission + $data['total']['commission_bonus_quarter'] + $data['total']['diff_employee_amount'] + $data['total']['delivery_money'];
        $result = '<table style="width: 100%; table-layout: auto; font-size: 12px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DSTC tính TNS tháng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DSTC tinh TNS quý</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>TNS tháng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>TNS quý</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>TNS tính lũy tiến</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>Thưởng thêm</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Thưởng THHD</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Tiền vận chuyển</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Tổng TN từ BH</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Lãi quá hạn</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>TNS bị trừ quá hạn</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center" colspan="2"><b>TỔNG CỘNG</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['standard_month']) != 0 ? formatCurrency($data['total']['standard_month']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['standard_quarter']) != 0 ? formatCurrency($data['total']['standard_quarter']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['commission_month']) != 0 ? formatCurrency($data['total']['commission_month']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['commission_quarter']) != 0 ? formatCurrency($data['total']['commission_quarter']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($total_sum_commission) != 0 ? formatCurrency($total_sum_commission) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['commission_bonus_quarter']) != 0 ? formatCurrency($data['total']['commission_bonus_quarter']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['diff_employee_amount']) != 0 ? formatCurrency($data['total']['diff_employee_amount']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['delivery_money']) != 0 ? formatCurrency($data['total']['delivery_money']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($total_total_income) != 0 ? formatCurrency($total_total_income) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['amount_interest']) != 0 ? formatCurrency($data['total']['amount_interest']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['minus_overdue']) != 0 ? formatCurrency($data['total']['minus_overdue']) : '-') .'</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public function getTable4Excel($data)
    {
        $rows = '';
        foreach ($data['data'] as $index => $item) {
            $sum_commission = $item->commission_month + $item->commission_quarter;
            $total_income = $sum_commission + $item->commission_bonus_quarter + $item->diff_employee_amount + $item->delivery_money;
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: center;">'. ($index + 1) .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left; color: #007bff" >'. str_replace('&', ' &amp; ', $item->contractable_code). '</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item->customer_code) .' - '. str_replace('&', ' &amp; ', $item->customer_name). '</td>';
            $rows .= '<td style="border: 1px solid black; text-align: left;">'. str_replace('&', ' &amp; ', $item->settlement_code). '</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->standard_month != 0 ? ($item->standard_month) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->standard_quarter != 0 ? ($item->standard_quarter) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->commission_month != 0 ? ($item->commission_month) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->commission_quarter != 0 ? ($item->commission_quarter) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($sum_commission != 0 ? ($sum_commission) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->commission_bonus_quarter != 0 ? ($item->commission_bonus_quarter) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->diff_employee_amount != 0 ? ($item->diff_employee_amount) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->delivery_money != 0 ? ($item->delivery_money) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($total_income != 0 ? ($total_income) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->amount_interest != 0 ? ($item->amount_interest) : '-') .'</td>';
            $rows .= '<td style="border: 1px solid black; text-align: right">'. ($item->minus_overdue != 0 ? ($item->minus_overdue) : '-') .'</td>';
            $rows .= '</tr>';
        }

        $total_sum_commission = $data['total']['commission_month'] + $data['total']['commission_quarter'];
        $total_total_income = $total_sum_commission + $data['total']['commission_bonus_quarter'] + $data['total']['diff_employee_amount'] + $data['total']['delivery_money'];
        $result = '<table style="width: 100%; table-layout: auto;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 200px"><b>Hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 200px"><b>Khách hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 120px"><b>Số quyết toán</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS tiêu chuẩn tính thưởng năng suất tháng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS tiêu chuẩn tính thưởng năng suất quý</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Thưởng năng suất tháng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Thưởng năng suất quý</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Thưởng năng suất tính lũy tiến</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>Thưởng thêm</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Thưởng thực hiện hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Tiền vận chuyển</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Tổng thu nhập từ bán hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Lãi quá hạn</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Thưởng năng suất bị trừ quá hạn</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center" colspan="4"><b>TỔNG CỘNG</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['standard_month']) != 0 ? ($data['total']['standard_month']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['standard_quarter']) != 0 ? ($data['total']['standard_quarter']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['commission_month']) != 0 ? ($data['total']['commission_month']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['commission_quarter']) != 0 ? ($data['total']['commission_quarter']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($total_sum_commission) != 0 ? ($total_sum_commission) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['commission_bonus_quarter']) != 0 ? ($data['total']['commission_bonus_quarter']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['diff_employee_amount']) != 0 ? ($data['total']['diff_employee_amount']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['delivery_money']) != 0 ? ($data['total']['delivery_money']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($total_total_income) != 0 ? ($total_total_income) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['amount_interest']) != 0 ? ($data['total']['amount_interest']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['minus_overdue']) != 0 ? ($data['total']['minus_overdue']) : '-') .'</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    public function getData($request) {
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo tổng hợp quyết toán hoa hồng quý của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo tổng hợp quyết toán hoa hồng quý của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo tổng hợp quyết toán hoa hồng quý của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo tổng hợp quyết toán hoa hồng quý của bộ phận'),
        ];

        $minute_cache = 5;
        $reload = true;

        // lấy dữ liệu
        $settlement_contracts = SettlementContract::query()
            ->select(['id', 'code', 'contractable_id', 'contractable_type', 'product_export_id', 'borrow_sell_id', 'handover_date', 'latest_payment_date',
                DB::raw("CONCAT(contractable_id,'-',contractable_type) as key_group")
            ])->get()->groupBy('key_group');
        $data_contracts = AccountDetail::getDataContractCommissionSettlementQuarter($request, $permissions);
        $data_invoices = AccountDetail::getDataContractCommissionSettlementQuarter($request, $permissions, 'invoiceable');
        $data_bills = AccountDetail::getDataContractCommissionSettlementQuarter($request, $permissions, 'billable');

        $revenue_contract_employees = AccountDetail::getRevenueContract($request, $permissions);
        $revenue_invoice_employees = AccountDetail::getRevenueContract($request, $permissions, 'invoice_employee_revenue');
        $revenue_bill_employees = AccountDetail::getRevenueContract($request, $permissions, 'bill_employee_revenue');

        $contracts = AccountDetail::getEmployeeCommissionContracts($request, $permissions, 'query');
        $rule_contracts = AccountDetail::getEmployeeCommissionRuleContracts($request, $permissions, 'query');
        $collections = $contracts->union($rule_contracts)->get()->unique('key_group');

        $data['total'] = Cache::get('total_detail');
        if ($reload == 'true' || !$data['total']) {
            $revenue_contract = 0;
            $actual_sale = 0;
            $cost_market = 0;
            $cost_sell = 0;
            $adjust_increase = 0;
            $revenue_no_commission = 0;
            foreach ($collections as $item) {
                $key_contract = $item->contractable_id . '-' . $item->contractable_type;
                $settlement_contract = $settlement_contracts[$key_contract] ?? null;

                if ($item->contract_type == 3) {
                    $key_invoice = $item->key_bill;
                    $data_invoice = $data_invoices[$key_invoice] ?? null;
                    $data_bill = $data_bills[$key_invoice] ?? null;
                    $revenue_invoice = $revenue_invoice_employees[$item->key_group] ?? null;
                    $revenue_bill = $revenue_bill_employees[$item->key_group] ?? null;
                    $export_id = $item->billable_id ?? $item->invoiceable_id ?? null;
                    $export_type = $item->billable_type ?? $item->invoiceable_type ?? null;
                    if ($export_type == ProductExport::class) {
                        $settlement_contract = $settlement_contract ? $settlement_contract->where('product_export_id', $export_id)->first() : null;
                    } else {
                        $settlement_contract = $settlement_contract ? $settlement_contract->where('borrow_sell_id', $export_id)->first() : null;
                    }
                    $revenue_contract += ($revenue_invoice['revenue_contract'] ?? 0) + ($revenue_bill['revenue_contract'] ?? 0);
                    $actual_sale += $settlement_contract ? (($revenue_invoice['actual_sale'] ?? 0) + ($revenue_bill['actual_sale'] ?? 0)) : 0;
                    $cost_market += ($data_invoice['cost_market'] ?? 0) + ($data_bill['cost_market'] ?? 0);
                    $cost_sell += ($data_invoice['cost_sell'] ?? 0) + ($data_bill['cost_sell'] ?? 0);
                    $adjust_increase += ($data_invoice['adjust_increase'] ?? 0) + ($data_bill['adjust_increase'] ?? 0);
                    $commission_month = ($data_invoice['commission_month'] ?? 0) + ($data_bill['commission_month'] ?? 0);
                    $commission_quarter = ($data_invoice['commission_quarter'] ?? 0) + ($data_bill['commission_quarter'] ?? 0);
                    if ($commission_month == 0 && $commission_quarter == 0) {
                        $revenue_no_commission += ($data_invoice['actual_sale'] ?? 0) + ($data_bill['actual_sale'] ?? 0);
                    }
                } else {
                    $key_employee = $key_contract.'-'.$item->employee_id;
                    $data_contract = $data_contracts[$key_contract] ?? null;
                    $data_revenue_contract = $revenue_contract_employees[$key_employee] ?? null;
                    $revenue_contract += $data_revenue_contract['revenue_contract'] ?? 0;
                    $actual_sale += $settlement_contract ? ($data_revenue_contract['actual_sale'] ?? 0) : 0;
                    $cost_market += $data_contract['cost_market'] ?? 0;
                    $cost_sell += $data_contract['cost_sell'] ?? 0;
                    $adjust_increase += $data_contract['adjust_increase'] ?? 0;
                    $commission_month = $data_contract['commission_month'] ?? 0;
                    $commission_quarter = $data_contract['commission_quarter'] ?? 0;
                    if ($commission_month == 0 && $commission_quarter == 0) {
                        $revenue_no_commission += $data_contract['actual_sale'] ?? 0;
                    }
                }
            }

            $data['total'] = AccountDetail::getDataCommissionSettlementQuarter($request, $permissions, 'employee', 'first');
            $data['total'] = array_merge($data['total'], [
                'revenue_contract' => $revenue_contract,
                'actual_sale' => $actual_sale,
                'cost_market' => $cost_market,
                'cost_sell' => $cost_sell,
                'adjust_increase' => $adjust_increase,
                'revenue_no_commission' => $revenue_no_commission,
            ]);
            Cache::put('total_detail', $data['total'], now()->addMinutes($minute_cache));
        }


        foreach ($collections as $item) {
            $key_contract = $item->contractable_id . '-' . $item->contractable_type;
            $settlement_contract = $settlement_contracts[$key_contract] ?? null;
            if ($item->contract_type == 3) {
                $key_invoice = $item->key_bill;
                $data_invoice = $data_invoices[$key_invoice] ?? null;
                $data_bill = $data_bills[$key_invoice] ?? null;
                $revenue_invoice = $revenue_invoice_employees[$item->key_group] ?? null;
                $revenue_bill = $revenue_bill_employees[$item->key_group] ?? null;
                $export_id = $item->billable_id ?? $item->invoiceable_id ?? null;
                $export_type = $item->billable_type ?? $item->invoiceable_type ?? null;

                if ($export_type == ProductExport::class) {
                    $export = ProductExport::query()->with(['parent'])->find($export_id);
                    $settlement_contract = $settlement_contract ? $settlement_contract->where('product_export_id', $export_id)->first() : null;
                    $item->date_accounting = $export->approved_time;
                } else {
                    $export = BorrowSell::query()->with(['parent'])->find($export_id);
                    $settlement_contract = $settlement_contract ? $settlement_contract->where('borrow_sell_id', $export_id)->first() : null;
                    $item->date_accounting = $export->created_at;
                }
                $item->export_link = $export ? $export->link : null;
                $item->export_code = $export ? $export->code : null;
                $item->export_requestable_link = $export->parent->link;
                $item->export_requestable_code = $export->parent->code;

                $revenue_contract = ($revenue_invoice['revenue_contract'] ?? 0) + ($revenue_bill['revenue_contract'] ?? 0);
                $actual_sale = $settlement_contract ? (($revenue_invoice['actual_sale'] ?? 0) + ($revenue_bill['actual_sale'] ?? 0)) : 0;
                $delivery_money = ($data_invoice['delivery_money'] ?? 0) + ($data_bill['delivery_money'] ?? 0);
                $tndn = ($data_invoice['tndn'] ?? 0) + ($data_bill['tndn'] ?? 0);
                $overdue_interest = ($data_invoice['overdue_interest'] ?? 0) + ($data_bill['overdue_interest'] ?? 0);
                $cost_market = ($data_invoice['cost_market'] ?? 0) + ($data_bill['cost_market'] ?? 0);
                $cost_sell = ($data_invoice['cost_sell'] ?? 0) + ($data_bill['cost_sell'] ?? 0);
                $adjust_increase = ($data_invoice['adjust_increase'] ?? 0) + ($data_bill['adjust_increase'] ?? 0);
                $diff_employee_amount = ($data_invoice['diff_employee_amount'] ?? 0) + ($data_bill['diff_employee_amount'] ?? 0);
                $commission_month = ($data_invoice['commission_month'] ?? 0) + ($data_bill['commission_month'] ?? 0);
                $commission_quarter = ($data_invoice['commission_quarter'] ?? 0) + ($data_bill['commission_quarter'] ?? 0);
                $revenue_no_commission = ($data_invoice['actual_sale'] ?? 0) + ($data_bill['actual_sale'] ?? 0);
            } else {
                $key_employee = $key_contract.'-'.$item->employee_id;
                $data_contract = $data_contracts[$key_contract] ?? null;
                $data_revenue_contract = $revenue_contract_employees[$key_employee] ?? null;
                $settlement_contract = $settlement_contract ? $settlement_contract->first() : null;
                $revenue_contract = $data_revenue_contract['revenue_contract'] ?? 0;
                $actual_sale = $settlement_contract ? ($data_revenue_contract['actual_sale'] ?? 0) : 0;
                $delivery_money = $data_contract['delivery_money'] ?? 0;
                $tndn = $data_contract['tndn'] ?? 0;
                $overdue_interest = $data_contract['overdue_interest'] ?? 0;
                $revenue_no_commission = $data_contract['actual_sale'] ?? 0;
                $cost_market = $data_contract['cost_market'] ?? 0;
                $cost_sell = $data_contract['cost_sell'] ?? 0;
                $adjust_increase = $data_contract['adjust_increase'] ?? 0;
                $diff_employee_amount = $data_contract['diff_employee_amount'] ?? 0;
                $commission_month = $data_contract['commission_month'] ?? 0;
                $commission_quarter = $data_contract['commission_quarter'] ?? 0;
            }
            if ($item->contractable_type == Contract::class) {
                $contract = Contract::query()->find($item->contractable_id);
            } else if ($item->contractable_type == ServiceContract::class) {
                $contract = ServiceContract::query()->find($item->contractable_id);
            } else if ($item->contractable_type == ProjectContract::class) {
                $contract = ProjectContract::query()->find($item->contractable_id);
            } else {
                $contract = FirmContract::query()->find($item->contractable_id);
            }
            $item->contract_link = $contract->link;
            $item->contract_code = $contract->code;

            if ($settlement_contract) {
                $item->settlement_contract_link = '<a href="' . route('settlementContract.show', ['id' => $settlement_contract->id]) . '">' . $settlement_contract->code . '</a>';
                $item->settlement_contract_code = $settlement_contract->code;
            }

            // số quyết toán
            $item->handover_date = $settlement_contract ? $settlement_contract->handover_date : null;
            $item->latest_payment_date = $settlement_contract ? $settlement_contract->latest_payment_date : null;
            $item->revenue_contract = $revenue_contract;
            $item->actual_sale = $actual_sale;
            $item->delivery_money = $delivery_money;
            $item->tndn = $tndn;
            $item->overdue_interest = $overdue_interest;
            $item->cost_market = $cost_market;
            $item->cost_sell = $cost_sell;
            $item->adjust_increase = $adjust_increase;
            $item->diff_employee_amount = $diff_employee_amount;
            $item->commission_month = $commission_month;
            $item->commission_quarter = $commission_quarter;
            if ($item->commission_month == 0 && $item->commission_quarter == 0) {
                $item->revenue_no_commission = $revenue_no_commission;
            } else {
                $item->revenue_no_commission = 0;
            }
            $item->total = $cost_market + $cost_sell + $adjust_increase;
        }

        return [$collections, $data['total']];
    }
}

<?php

namespace App\Services\PrintTemplate;

use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\BillCommissionSettlementQuarterEmployee;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;
use App\Model\Sale\SettlementContract;
use App\Model\Warehouse\ProductExport;
use App\Quotation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CommissionSettlementQuarterPrint
{
    public $total = [];

    public function getTable($data)
    {
        $rows = '';
        foreach ($data['data'] as $index => $department) {
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: left; text-transform: uppercase;"><b>'. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['standard_month'] != 0 ? formatCurrency($department['standard_month']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['standard_quarter'] != 0 ? formatCurrency($department['standard_quarter']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['commission_month'] != 0 ? formatCurrency($department['commission_month']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['commission_quarter'] != 0 ? formatCurrency($department['commission_quarter']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['sum_commission'] != 0 ? formatCurrency($department['sum_commission']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b></b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['commission_bonus_quarter'] != 0 ? formatCurrency($department['commission_bonus_quarter']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['diff_employee_amount'] != 0 ? formatCurrency($department['diff_employee_amount']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['delivery_money'] != 0 ? formatCurrency($department['delivery_money']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['total_income'] != 0 ? formatCurrency($department['total_income']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['amount_interest'] != 0 ? formatCurrency($department['amount_interest']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['minus_overdue'] != 0 ? formatCurrency($department['minus_overdue']) : '-') .'</b></td>';
            $rows .= '</tr>';
            foreach ($department['employees'] as $companyIndex => $employee) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($companyIndex + 1) .'</td>';
                $rows .= '<td style="border: 1px solid black; color: #007bff; text-align: left;">'. str_replace('&', ' &amp; ', $employee['code'] ) .' - '. str_replace('&', ' &amp; ', $employee['name'] ).'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($employee['standard_month'] != 0 ? formatCurrency($employee['standard_month']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($employee['standard_quarter'] != 0 ? formatCurrency($employee['standard_quarter']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['commission_month'] != 0 ? formatCurrency($employee['commission_month']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['commission_quarter'] != 0 ? formatCurrency($employee['commission_quarter']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['sum_commission'] != 0 ? formatCurrency($employee['sum_commission']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['progressive_approval_percent'] != 0 ? formatCurrency($employee['progressive_approval_percent']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['commission_bonus_quarter'] != 0 ? formatCurrency($employee['commission_bonus_quarter']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['diff_employee_amount'] != 0 ? formatCurrency($employee['diff_employee_amount']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['delivery_money'] != 0 ? formatCurrency($employee['delivery_money']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['total_income'] != 0 ? formatCurrency($employee['total_income']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['amount_interest'] != 0 ? formatCurrency($employee['amount_interest']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['minus_overdue'] != 0 ? formatCurrency($employee['minus_overdue']) : '-') .'</td>';
                $rows .= '</tr>';
            }
        }

        $result = '<table style="width: 100%; table-layout: auto; font-size: 12px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px"><b>Nhân viên</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS tính thưởng năng suất tháng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS tiêu chuẩn tính thưởng năng suất quý</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Thưởng năng suất tháng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Thưởng năng suất quý</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Tổng thưởng năng suất tính lũy tiến</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 50px"><b>% Lũy tiến</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>Thưởng thêm</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Thưởng thực hiện hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Tiền vận chuyển</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Tổng thu nhập từ bán hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Lãi quá hạn</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Thưởng năng suất bị trừ quá hạn</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center" colspan="2"><b>TỔNG CỘNG</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['standard_month']) != 0 ? formatCurrency($data['total']['standard_month']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['standard_quarter']) != 0 ? formatCurrency($data['total']['standard_quarter']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['commission_month']) != 0 ? formatCurrency($data['total']['commission_month']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['commission_quarter']) != 0 ? formatCurrency($data['total']['commission_quarter']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['commission_month'] + $data['total']['commission_quarter']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b></b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['commission_bonus_quarter']) != 0 ? formatCurrency($data['total']['commission_bonus_quarter']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['diff_employee_amount']) != 0 ? formatCurrency($data['total']['diff_employee_amount']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['delivery_money']) != 0 ? formatCurrency($data['total']['delivery_money']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. formatCurrency($data['total']['delivery_money'] + $data['total']['diff_employee_amount'] + $data['total']['commission_bonus_quarter'] + $data['total']['commission_quarter'] + $data['total']['commission_month']) .'</b></td>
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
        foreach ($data['data'] as $index => $department) {
            $rows .= '<tr>';
            $rows .= '<td style="border: 1px solid black; text-align: left;"><b>'. ($index + 1) .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: left; text-transform: uppercase;"><b>'. str_replace('&', ' &amp; ', $department['name']). '</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['standard_month'] != 0 ? ($department['standard_month']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['standard_quarter'] != 0 ? ($department['standard_quarter']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['commission_month'] != 0 ? ($department['commission_month']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['commission_quarter'] != 0 ? ($department['commission_quarter']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['sum_commission'] != 0 ? ($department['sum_commission']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b></b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['commission_bonus_quarter'] != 0 ? ($department['commission_bonus_quarter']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['diff_employee_amount'] != 0 ? ($department['diff_employee_amount']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['delivery_money'] != 0 ? ($department['delivery_money']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['total_income'] != 0 ? ($department['total_income']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['amount_interest'] != 0 ? ($department['amount_interest']) : '-') .'</b></td>';
            $rows .= '<td style="border: 1px solid black; text-align: right"><b>'. ($department['minus_overdue'] != 0 ? ($department['minus_overdue']) : '-') .'</b></td>';
            $rows .= '</tr>';
            foreach ($department['employees'] as $companyIndex => $employee) {
                $rows .= '<tr>';
                $rows .= '<td style="border: 1px solid black; text-align: left;">'. ($index + 1).'.'. ($companyIndex + 1) .'</td>';
                $rows .= '<td style="border: 1px solid black; color: #007bff; text-align: left;">'. str_replace('&', ' &amp; ', $employee['code'] ) .' - '. str_replace('&', ' &amp; ', $employee['name'] ).'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($employee['standard_month'] != 0 ? ($employee['standard_month']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right;">'. ($employee['standard_quarter'] != 0 ? ($employee['standard_quarter']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['commission_month'] != 0 ? ($employee['commission_month']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['commission_quarter'] != 0 ? ($employee['commission_quarter']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['sum_commission'] != 0 ? ($employee['sum_commission']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['progressive_approval_percent'] != 0 ? ($employee['progressive_approval_percent']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['commission_bonus_quarter'] != 0 ? ($employee['commission_bonus_quarter']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['diff_employee_amount'] != 0 ? ($employee['diff_employee_amount']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['delivery_money'] != 0 ? ($employee['delivery_money']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['total_income'] != 0 ? ($employee['total_income']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['amount_interest'] != 0 ? ($employee['amount_interest']) : '-') .'</td>';
                $rows .= '<td style="border: 1px solid black; text-align: right">'. ($employee['minus_overdue'] != 0 ? ($employee['minus_overdue']) : '-') .'</td>';
                $rows .= '</tr>';
            }
        }

        $result = '<table style="width: 100%; table-layout: auto; font-size: 12px;">
            <thead>
                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 50px"><b>STT</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 300px"><b>Nhân viên</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS tính thưởng năng suất tháng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>DS tiêu chuẩn tính thưởng năng suất quý</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Thưởng năng suất tháng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Thưởng năng suất quý</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Tổng thưởng năng suất tính lũy tiến</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 50px"><b>% Lũy tiến</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 70px"><b>Thưởng thêm</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Thưởng thực hiện hợp đồng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Tiền vận chuyển</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Tổng thu nhập từ bán hàng</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Lãi quá hạn</b></td>
                    <td style="border: 1px solid black; text-align: center; width: 100px"><b>Thưởng năng suất bị trừ quá hạn</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; text-align: center" colspan="2"><b>TỔNG CỘNG</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['standard_month']) != 0 ? ($data['total']['standard_month']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['standard_quarter']) != 0 ? ($data['total']['standard_quarter']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['commission_month']) != 0 ? ($data['total']['commission_month']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['commission_quarter']) != 0 ? ($data['total']['commission_quarter']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['commission_month'] + $data['total']['commission_quarter']) .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b></b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['commission_bonus_quarter']) != 0 ? ($data['total']['commission_bonus_quarter']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['diff_employee_amount']) != 0 ? ($data['total']['diff_employee_amount']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. (($data['total']['delivery_money']) != 0 ? ($data['total']['delivery_money']) : '-') .'</b></td>
                    <td style="border: 1px solid black; text-align: right"><b>'. ($data['total']['delivery_money'] + $data['total']['diff_employee_amount'] + $data['total']['commission_bonus_quarter'] + $data['total']['commission_quarter'] + $data['total']['commission_month']) .'</b></td>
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
        $reload = $request->reload;
        $minute_cache = 5;
        $permissions = [
            'is_all_company' => auth()->user()->can('Xem báo cáo tổng hợp quyết toán hoa hồng quý của tổng công ty'),
            'is_company' => auth()->user()->can('Xem báo cáo tổng hợp quyết toán hoa hồng quý của công ty'),
            'is_department' => auth()->user()->can('Xem báo cáo tổng hợp quyết toán hoa hồng quý của phòng ban'),
            'is_part' => auth()->user()->can('Xem báo cáo tổng hợp quyết toán hoa hồng quý của bộ phận'),
        ];


        // lay du lieu tinh toan
        $revenue_contract_employees = Cache::get('revenue_contracts');
        if ($reload == 'true' || !$revenue_contract_employees) {
            $revenue_contract_employees = AccountDetail::getRevenueContract($request, $permissions);
            Cache::put('revenue_contract_employees', $revenue_contract_employees, now()->addMinutes($minute_cache));
        }

        $revenue_invoice_employees = AccountDetail::getRevenueContract($request, $permissions, 'invoice_employee_revenue');
        $revenue_bill_employees = AccountDetail::getRevenueContract($request, $permissions, 'bill_employee_revenue');

        $data_contracts = Cache::get('data_contracts');
        if ($reload == 'true' || !$data_contracts) {
            $data_contracts = AccountDetail::getDataContractCommissionSettlementQuarter($request, $permissions);
            Cache::put('data_contracts', $data_contracts, now()->addMinutes($minute_cache));
        }

        $data_invoices = AccountDetail::getDataContractCommissionSettlementQuarter($request, $permissions, 'invoiceable');
        $data_bills = AccountDetail::getDataContractCommissionSettlementQuarter($request, $permissions, 'billable');

        $employee_contracts = Cache::get('employee_contracts');
        if ($reload == 'true' || !$employee_contracts) {
            $employee_contracts = AccountDetail::getEmployeeCommissionContracts($request, $permissions)->groupBy('employee_id');
            Cache::put('employee_contracts', $employee_contracts, now()->addMinutes($minute_cache));
        }

        $employee_rule_contracts = Cache::get('employee_rule_contracts');
        if ($reload == 'true' || !$employee_rule_contracts) {
            $employee_rule_contracts = AccountDetail::getEmployeeCommissionRuleContracts($request, $permissions)
                ->unique('key_group')
                ->groupBy('employee_id');
            Cache::put('employee_rule_contracts', $employee_rule_contracts, now()->addMinutes($minute_cache));
        }

        $commission_settlement_quarter_employees = BillCommissionSettlementQuarterEmployee::getBillCommissionSettlementByEmployee($request, $permissions);
        if ($request->date_from) {
            $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d 00:00:00');
        }
        if ($request->date_to) {
            $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d 23:59:59');
        }
        $settlement_contracts = SettlementContract::query()
            ->select(['id', 'code', 'contractable_id', 'contractable_type', 'product_export_id', 'borrow_sell_id', 'handover_date', 'latest_payment_date',
                DB::raw("CONCAT(contractable_id,'-',contractable_type) as key_group")
            ])
            ->where('date_accounting', '>=', $date_from)
            ->where('date_accounting', '<=', $date_to)
            ->get()
            ->groupBy('key_group');
        // params chua toan bo du lieu query
        $params = compact([
            'revenue_contract_employees',
            'revenue_invoice_employees',
            'revenue_bill_employees',
            'data_contracts',
            'data_invoices',
            'data_bills',
            'employee_contracts',
            'employee_rule_contracts',
            'commission_settlement_quarter_employees',
            'settlement_contracts'
        ]);

        // tinh tong
        $data_commission_settlements = Cache::get('data_commission_settlements');
        if ($reload == 'true' || !$data_commission_settlements) {
            $data_commission_settlements = AccountDetail::getDataCommissionSettlementQuarter($request, $permissions);
            Cache::put('data_commission_settlements', $data_commission_settlements, now()->addMinutes($minute_cache));
        }

        $result['total'] = Cache::get('total');
        $summary_departments = Cache::get('summary_departments');
        if ($reload == 'true' || !$result['total'] || !$summary_departments) {
            $revenue_contract = 0;
            $revenue_no_commission = 0;
            $actual_sale = 0;
            $cost_market = 0;
            $cost_sell = 0;
            $adjust_increase = 0;
            $overdue_commission = 0;
            $summary_departments = [];
            foreach ($data_commission_settlements as $data_commission_settlement) {
                $department_id = $data_commission_settlement->department_id;
                if ($department_id) {
                    if (!isset($summary_departments[$department_id])) {
                        $summary_departments[$department_id] = ['index' => count($summary_departments) + 1, 'employees' => []];
                    };
                    $employees = $summary_departments[$department_id]['employees'];
                    if (!isset($employees[$data_commission_settlement->employee_id])) {
                        $employees[$data_commission_settlement->employee_id] = ['index' => count($employees) + 1];
                    }
                    $summary_departments[$department_id]['employees'] = $employees;
                }

                $contracts = $employee_contracts[$data_commission_settlement->employee_id] ?? [];
                $rule_contracts = $employee_rule_contracts[$data_commission_settlement->employee_id] ?? [];
                foreach ($contracts as $contract) {
                    $key_contract = $contract->contractable_id . '-' . $contract->contractable_type;
                    $key_employee = $key_contract.'-'.$data_commission_settlement->employee_id;
                    $settlement_contract = $settlement_contracts[$key_contract] ?? null;
                    $data_contract = $data_contracts[$key_contract] ?? null;
                    $data_revenue_contract = $revenue_contract_employees[$key_employee] ?? null;
                    $revenue_contract += $data_revenue_contract['revenue_contract'] ?? 0;
                    $actual_sale += $settlement_contract ? ($data_revenue_contract['actual_sale'] ?? 0) : 0;

                    if ($data_contract) {
                        if ($data_contract['commission_month'] == 0 && $data_contract['commission_quarter'] == 0 && $settlement_contract) {
                            $revenue_no_commission += $data_revenue_contract['actual_sale'] ?? 0;
                        }
                        $cost_market += $data_contract['cost_market'] ?? 0;
                        $cost_sell += $data_contract['cost_sell'] ?? 0;
                        $adjust_increase += $data_contract['adjust_increase'] ?? 0;
                    }

                }
                foreach ($rule_contracts as $contract) {
                    $key_contract = $contract->contractable_id.'-'.$contract->contractable_type;
                    $export_id = $contract->billable_id ?? $contract->invoiceable_id ?? null;
                    $export_type = $contract->billable_type ?? $contract->invoiceable_type ?? null;
                    $settlement_contract = $settlement_contracts[$key_contract] ?? null;
                    if ($settlement_contract) {
                        if ($export_id && $export_type == ProductExport::class) {
                            $settlement_contract = $settlement_contract->where('product_export_id', $export_id)->first();
                        } else {
                            $settlement_contract = $settlement_contract->where('borrow_sell_id', $export_id)->first();
                        }
                    }
                    $key_bill = $contract->key_bill;
                    $data_invoice = $data_invoices[$key_bill] ?? null;
                    $data_bill = $data_bills[$key_bill] ?? null;
                    $revenue_invoice = $revenue_invoice_employees[$contract->key_group] ?? null;
                    $revenue_bill = $revenue_bill_employees[$contract->key_group] ?? null;
                    $revenue_contract += ($revenue_invoice['revenue_contract'] ?? 0) + ($revenue_bill['revenue_contract'] ?? 0);
                    $commission_month = ($data_invoice['commission_month'] ?? 0) + ($data_bill['commission_month'] ?? 0);
                    $commission_quarter = ($data_invoice['commission_quarter'] ?? 0) + ($data_bill['commission_quarter'] ?? 0);
                    if ($commission_month == 0 && $commission_quarter == 0 && $settlement_contract) {
                        $revenue_no_commission += ($revenue_invoice['actual_sale'] ?? 0) + ($revenue_bill['actual_sale'] ?? 0);
                    }
                    $actual_sale += $settlement_contract ? (($revenue_invoice['actual_sale'] ?? 0) + ($revenue_bill['actual_sale'] ?? 0)) : 0;
                    $cost_market += ($data_invoice['cost_market'] ?? 0) + ($data_bill['cost_market'] ?? 0);
                    $cost_sell += ($data_invoice['cost_sell'] ?? 0) + ($data_bill['cost_sell'] ?? 0);
                    $adjust_increase += ($data_invoice['adjust_increase'] ?? 0) + ($data_bill['adjust_increase'] ?? 0);
                }
            }

            $result['total'] = AccountDetail::getDataCommissionSettlementQuarter($request, $permissions, 'none', 'first');
            $result['total'] = array_merge($result['total'], [
                'revenue_contract' => $revenue_contract,
                'revenue_no_commission' => $revenue_no_commission,
                'actual_sale' => $actual_sale,
                'cost_market' => $cost_market,
                'cost_sell' => $cost_sell,
                'adjust_increase' => $adjust_increase,
                'overdue_commission' => $overdue_commission
            ]);
            Cache::put('total', $result['total'], now()->addMinutes($minute_cache));
            Cache::put('summary_departments', $summary_departments, now()->addMinutes($minute_cache));
        }


        $params = array_merge($params, compact(['summary_departments']));
        $data = $this->renderCommissionSettlementQuarterEmployee($data_commission_settlements, $params);

        $this->total = $result['total'];
        return $data;
    }

    public function renderCommissionSettlementQuarterEmployee($data_commission_settlements, $params = [])
    {
        $revenue_contract_employees = $params['revenue_contract_employees'];
        $revenue_invoice_employees = $params['revenue_invoice_employees'];
        $revenue_bill_employees = $params['revenue_bill_employees'];
        $data_contracts = $params['data_contracts'];
        $data_invoices = $params['data_invoices'];
        $data_bills = $params['data_bills'];
        $employee_contracts = $params['employee_contracts'];
        $employee_rule_contracts = $params['employee_rule_contracts'];
        $commission_settlement_quarter_employees = $params['commission_settlement_quarter_employees'];
        $settlement_contracts = $params['settlement_contracts'];
        $summary_departments = $params['summary_departments'];
        $departments = [];
        foreach ($data_commission_settlements as $data_commission_settlement) {
            $department_id = $data_commission_settlement->department_id;
            $revenue_contract = 0;
            $revenue_no_commission = 0;
            $actual_sale = 0;
            $cost_market = 0;
            $cost_sell = 0;
            $adjust_increase = 0;
            $overdue_commission = 0;
            $contracts = $employee_contracts[$data_commission_settlement->employee_id] ?? [];
            $rule_contracts = $employee_rule_contracts[$data_commission_settlement->employee_id] ?? [];

            foreach ($contracts as $contract) {
                $key_contract = $contract->contractable_id . '-' . $contract->contractable_type;
                $key_employee = $key_contract.'-'.$data_commission_settlement->employee_id;
                $data_contract = $data_contracts[$key_contract] ?? null;
                $data_revenue_contract = $revenue_contract_employees[$key_employee] ?? null;
                $settlement_contract = $settlement_contracts[$key_contract] ?? null;
                $revenue_contract += $data_revenue_contract['revenue_contract'] ?? 0;
                $actual_sale += $settlement_contract ? ($data_revenue_contract['actual_sale'] ?? 0) : 0;

                if ($data_contract) {
                    if ($data_contract['commission_month'] == 0 && $data_contract['commission_quarter'] == 0 && $settlement_contract) {
                        $revenue_no_commission += $data_revenue_contract['actual_sale'] ?? 0;
                    }
                    $cost_market += $data_contract['cost_market'] ?? 0;
                    $cost_sell += $data_contract['cost_sell'] ?? 0;
                    $adjust_increase += $data_contract['adjust_increase'] ?? 0;
                }
            }

            foreach ($rule_contracts as $contract) {
                $key_contract = $contract->contractable_id.'-'.$contract->contractable_type;
                $export_id = $contract->billable_id ?? $contract->invoiceable_id ?? null;
                $export_type = $contract->billable_type ?? $contract->invoiceable_type ?? null;
                $settlement_contract = $settlement_contracts[$key_contract] ?? null;
                if ($export_type == ProductExport::class) {
                    $settlement_contract = $settlement_contract ? $settlement_contract->where('product_export_id', $export_id)->first() : null;
                } else {
                    $settlement_contract = $settlement_contract ? $settlement_contract->where('borrow_sell_id', $export_id)->first() : null;
                }

                $key_bill = $contract->key_bill;

                $data_invoice = $data_invoices[$key_bill] ?? null;
                $data_bill = $data_bills[$key_bill] ?? null;
                $revenue_invoice = $revenue_invoice_employees[$contract->key_group] ?? null;
                $revenue_bill = $revenue_bill_employees[$contract->key_group] ?? null;
                $revenue_contract += (($revenue_invoice['revenue_contract'] ?? 0) + ($revenue_bill['revenue_contract'] ?? 0));
                $commission_month = ($data_invoice['commission_month'] ?? 0) + ($data_bill['commission_month'] ?? 0);
                $commission_quarter = ($data_invoice['commission_quarter'] ?? 0) + ($data_bill['commission_quarter'] ?? 0);
                if ($commission_month == 0 && $commission_quarter == 0 && $settlement_contract) {
                    $revenue_no_commission += ($revenue_invoice['actual_sale'] ?? 0) + ($revenue_bill['actual_sale'] ?? 0);
                }
                $actual_sale += $settlement_contract ? (($revenue_invoice['actual_sale'] ?? 0) + ($revenue_bill['actual_sale'] ?? 0)) : 0;
                $cost_market += ($data_invoice['cost_market'] ?? 0) + ($data_bill['cost_market'] ?? 0);
                $cost_sell += ($data_invoice['cost_sell'] ?? 0) + ($data_bill['cost_sell'] ?? 0);
                $adjust_increase += ($data_invoice['adjust_increase'] ?? 0) + ($data_bill['adjust_increase'] ?? 0);
            }

            if ($department_id) {
                if (isset($departments[$department_id])) {
                    $departments[$department_id]['actual_sale'] += $actual_sale;
                    $departments[$department_id]['revenue_contract'] += $revenue_contract;
                    $departments[$department_id]['delivery_money'] += $data_commission_settlement->delivery_money;
                    $departments[$department_id]['tndn'] += $data_commission_settlement->tndn;
                    $departments[$department_id]['overdue_interest'] += $data_commission_settlement->overdue_interest;
                    $departments[$department_id]['diff_employee_amount'] += $data_commission_settlement->diff_employee_amount;
                    $departments[$department_id]['commission_month'] += $data_commission_settlement->commission_month;
                    $departments[$department_id]['commission_quarter'] += $data_commission_settlement->commission_quarter;
                    $departments[$department_id]['sum_commission'] += ($data_commission_settlement->commission_month + $data_commission_settlement->commission_quarter);
                    $departments[$department_id]['commission_bonus_quarter'] += $data_commission_settlement->commission_bonus_quarter;
                    $departments[$department_id]['cost_market'] += $cost_market;
                    $departments[$department_id]['cost_sell'] += $cost_sell;
                    $departments[$department_id]['adjust_increase'] += $adjust_increase;
                    $departments[$department_id]['revenue_no_commission'] += $revenue_no_commission;
                    $departments[$department_id]['overdue_commission'] += $overdue_commission;
                    $departments[$department_id]['total_income'] += ($data_commission_settlement->diff_employee_amount + $data_commission_settlement->commission_month + $data_commission_settlement->commission_quarter + $data_commission_settlement->commission_bonus_quarter - $data_commission_settlement->delivery_money) ?? 0;

                } else {
                    $departments[$department_id] = [
                        'index' => $summary_departments[$department_id]['index'] ?? 0,
                        'name' => $data_commission_settlement->department_name,
                        'actual_sale' => $actual_sale,
                        'delivery_money' => $data_commission_settlement->delivery_money ?? 0,
                        'tndn' => $data_commission_settlement->tndn ?? 0,
                        'overdue_interest' => $data_commission_settlement->overdue_interest ?? 0,
                        'cost_market' => $cost_market ?? 0,
                        'cost_sell' => $cost_sell ?? 0,
                        'adjust_increase' => $adjust_increase ?? 0,
                        'revenue_contract' => $revenue_contract,
                        'revenue_no_commission' => $revenue_no_commission,
                        'overdue_commission' => $overdue_commission,
                        'diff_employee_amount' => $data_commission_settlement->diff_employee_amount ?? 0,
                        'commission_month' => $data_commission_settlement->commission_month ?? 0,
                        'commission_quarter' => $data_commission_settlement->commission_quarter ?? 0,
                        'sum_commission' => ($data_commission_settlement->commission_month ?? 0) + ($data_commission_settlement->commission_quarter ?? 0),
                        'commission_bonus_quarter' => $data_commission_settlement->commission_bonus_quarter ?? 0,
                        'total_income' => ($data_commission_settlement->diff_employee_amount + $data_commission_settlement->commission_month + $data_commission_settlement->commission_quarter + $data_commission_settlement->commission_bonus_quarter - $data_commission_settlement->delivery_money) ?? 0,
                        'employees' => []
                    ];
                }
                $employees = $summary_departments[$department_id]['employees'] ?? [];
                $commission_settlement_quarter_employee = $commission_settlement_quarter_employees[$data_commission_settlement->employee_id] ?? null;
                $employee = [
                    'index' => $employees[$data_commission_settlement->employee_id]['index'] ?? 0,
                    'id' => $data_commission_settlement->employee_id,
                    'code' => $data_commission_settlement->employee_code,
                    'name' => $data_commission_settlement->employee_name,

                    'actual_sale' => $actual_sale,
                    'delivery_money' => $data_commission_settlement->delivery_money ?? 0,
                    'tndn' => $data_commission_settlement->tndn ?? 0,
                    'overdue_interest' => $data_commission_settlement->overdue_interest ?? 0,
                    'cost_market' => $cost_market ?? 0,
                    'cost_sell' => $cost_sell ?? 0,
                    'adjust_increase' => $adjust_increase ?? 0,
                    'revenue_contract' => $revenue_contract,
                    'revenue_no_commission' => $revenue_no_commission,
                    'overdue_commission' => $overdue_commission,
                    'diff_employee_amount' => $data_commission_settlement->diff_employee_amount ?? 0,
                    'commission_month' => $data_commission_settlement->commission_month ?? 0,
                    'commission_quarter' => $data_commission_settlement->commission_quarter ?? 0,
                    'sum_commission' => ($data_commission_settlement->commission_month ?? 0) + ($data_commission_settlement->commission_quarter ?? 0),
                    'commission_bonus_quarter' => $data_commission_settlement->commission_bonus_quarter ?? 0,
                    'total_income' => ($data_commission_settlement->diff_employee_amount + $data_commission_settlement->commission_month + $data_commission_settlement->commission_quarter + $data_commission_settlement->commission_bonus_quarter - $data_commission_settlement->delivery_money) ?? 0,
                    'percent' => $commission_settlement_quarter_employee->progressive_approval_percent ?? 0
                ];

                array_push($departments[$department_id]['employees'], $employee);
            }
        }
        return collect(array_values($departments));
    }

}

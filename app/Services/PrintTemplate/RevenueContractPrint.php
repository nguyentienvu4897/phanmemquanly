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
use App\Model\Sale\SettlementContract;
use App\Model\Sale\SupportAccounting;
use App\Model\Sale\SupportAccountingEmployee;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Quotation;
use App\Services\Contracts\SearchContractService;
use App\Services\Reports\RevenueCommissionService;
use App\Services\Reports\RevenueContractService;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class RevenueContractPrint
{
    public $total = [];

    public function getTable($request, $user = null)
    {
        $result = $this->getData($request, $user);
        $data = $result['data'];
        $total = $result['total'];

        $table = '';
        $table = $table . '<tr>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black"></td>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black"></td>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black" colspan="3">Tổng cộng</td>';
        $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$total['revenue_contract_valid'] != 0 ? formatCurrency($total['revenue_contract_valid']) . ' ('.$total['qty_record_contract'].')' : '-') .'</td>';
        $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$total['revenue_calculate_commission_month'] ? formatCurrency($total['revenue_calculate_commission_month']) :'') .'</td>';
        $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$total['revenue_calculate_commission_quarter'] ? formatCurrency($total['revenue_calculate_commission_quarter']) : '') .'</td>';
        $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$total['revenue_contract'] ? formatCurrency($total['revenue_contract']) : '') .'</td>';
        $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$total['revenue_real_export'] ? formatCurrency($total['revenue_real_export'])  : '') .'</td>';
        $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$total['temporary_income'] ? formatCurrency($total['temporary_income']) : '') .'</td>';
        $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$total['real_income'] ?  formatCurrency($total['real_income']) : '') .'</td>';
        $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$total['revenue_real_income'] ? formatCurrency($total['revenue_real_income']) : '') .'</td>';

        if(! $data) {
            return ['', $total];
        }

        foreach ($data as $index => $item) {
            $contractCode = '';
            if(@$item['export_id']) {
                $contractCode = $item['contract_code'] . '<br>'. $item['export_code'] . '('.$item['export_request_code'].')';
            } else {
                $contractCode = $item['contract_code'] ;
            }
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .str_replace('&', ' &amp; ', $contractCode ). '</td>';
            $table = $table . '<td style="text-align: left; border: 1px solid black">' .str_replace('&', ' &amp; ',  $item['customer_code']. ' - '. $item['customer_name'] ) . '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .$item['nvkd']. '</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .$item['department_name']. '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$item['revenue_contract_valid'] != 0 ? (formatCurrency($item['revenue_contract_valid'])) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$item['revenue_calculate_commission_month'] != 0 ? (formatCurrency($item['revenue_calculate_commission_month'])) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$item['revenue_calculate_commission_quarter'] != 0 ? (formatCurrency($item['revenue_calculate_commission_quarter'])) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$item['revenue_contract'] != 0 ? (formatCurrency($item['revenue_contract'])) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$item['revenue_real_export'] != 0 ? (formatCurrency($item['revenue_real_export'])) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$item['temporary_income'] != 0 ? (formatCurrency($item['temporary_income'])) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$item['real_income'] != 0 ? (formatCurrency($item['real_income'])) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$item['revenue_real_income'] != 0 ? (formatCurrency($item['revenue_real_income'])) : '-') . '</td>';
            $table = $table . '</tr>';
        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>Đơn hàng/Hợp đồng</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>Khách hàng</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>NVKD</b></td>

                <td style="text-align: center; width: 260px; border: 1px solid black"><b>Phòng ban</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>DT hợp đồng hiệu lực trong kỳ</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>DT tính HH tháng</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>DT tính HH quý</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>DT theo HĐ</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>DT thực xuất</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>Tạm thu tiền</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>Số tiền thực thu</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>DT thực thu</b></td>
            </tr>

            ' . $table . '

            </tbody>
        </table>';

        $countRecord = count($data);

        return [$result, $countRecord];
    }

    public function getTable4Excel($request, $user = null)
    {
        $result = $this->getData($request, $user);
        $data = $result['data'];
        $total = $result['total'];

            $table = '';
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black"></td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black"></td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black" colspan="3">Tổng cộng</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$total['revenue_contract_valid'] != 0 ? ($total['revenue_contract_valid'] . ' ('.$total['qty_record_contract'].')') : '-') .'</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$total['revenue_calculate_commission_month'] ?? '') .'</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$total['revenue_calculate_commission_quarter'] ?? '') .'</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$total['revenue_contract'] ?? '') .'</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$total['revenue_real_export'] ?? '') .'</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$total['temporary_income'] ?? '') .'</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$total['real_income'] ?? '') .'</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$total['revenue_real_income'] ?? '') .'</td>';

        if(! $data) {
            return ['', $total];
        }

        foreach ($data as $index => $item) {
            $contractCode = '';
            if(@$item['export_id']) {
                $contractCode = $item['contract_code'] . '<br>'. $item['export_code'] . '('.$item['export_request_code'].')';
            } else {
                $contractCode = $item['contract_code'] ;
            }
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .str_replace('&', ' &amp; ', $contractCode ). '</td>';
            $table = $table . '<td style="text-align: left; border: 1px solid black">' .str_replace('&', ' &amp; ',  $item['customer_code']. ' - '. $item['customer_name'] ) . '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' .$item['nvkd']. '</td>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .$item['department_name']. '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$item['revenue_contract_valid'] != 0 ? ($item['revenue_contract_valid']) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$item['revenue_calculate_commission_month'] != 0 ? ($item['revenue_calculate_commission_month']) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$item['revenue_calculate_commission_quarter'] != 0 ? ($item['revenue_calculate_commission_quarter']) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$item['revenue_contract'] != 0 ? ($item['revenue_contract']) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$item['revenue_real_export'] != 0 ? ($item['revenue_real_export']) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$item['temporary_income'] != 0 ? ($item['temporary_income']) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$item['real_income'] != 0 ? ($item['real_income']) : '-') . '</td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">' . (@$item['revenue_real_income'] != 0 ? ($item['revenue_real_income']) : '-') . '</td>';
            $table = $table . '</tr>';
        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>Đơn hàng/Hợp đồng</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>Khách hàng</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>NVKD</b></td>

                <td style="text-align: center; width: 260px; border: 1px solid black"><b>Phòng ban</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>DT hợp đồng hiệu lực trong kỳ</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>DT tính HH tháng</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>DT tính HH quý</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>DT theo HĐ</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>DT thực xuất</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>Tạm thu tiền</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>Số tiền thực thu</b></td>
                <td style="text-align: center; width: 260px; border: 1px solid black"><b>DT thực thu</b></td>
            </tr>

            ' . $table . '

            </tbody>
        </table>';

        $countRecord = count($data);

        return [$result, $countRecord];
    }

    public function getData($request, $user) {
        if(! $user) {
            $user = auth()->user();
        }

        $reload = true;
        $minute_cache = 3;
        $permissions = [
            'is_all_company' => $user->can('Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của tổng công ty'),
            'is_company' => $user->can('Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của công ty'),
            'is_department' => $user->can('Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của phòng ban'),
            'is_part' => $user->can('Xem báo cáo theo dõi chỉ tiêu KD theo thời gian của bộ phận'),
        ];

        $revenue_contracts = AccountDetail::getRevenueContract($request, $permissions, 'contractable');
        $revenue_invoices = AccountDetail::getRevenueContract($request, $permissions, 'invoiceable');
        $revenue_bills = AccountDetail::getRevenueContract($request, $permissions, 'billable');

        if ($permissions['is_all_company'] || $permissions['is_company']) {
            $commission_contracts = AccountDetail::getCommissionContract($request, $permissions);
            $commission_invoices = AccountDetail::getCommissionContract($request, $permissions, 'invoiceable');
            $commission_bills = AccountDetail::getCommissionContract($request, $permissions, 'billable');
        } else {
            $commission_contract_employees = AccountDetail::getCommissionEmployee($request, $permissions, 'contract_employee');
            $commission_invoice_employees = AccountDetail::getCommissionEmployee($request, $permissions, 'invoice_employee');
            $commission_bill_employees = AccountDetail::getCommissionEmployee($request, $permissions, 'bill_employee');
        }


        // $product_exports = ProductExport::getDataForRender();
        // $borrow_sells = BorrowSell::getDataForRender();
        $support_accountings = SupportAccounting::getSupportAccounting();
        $settlement_contracts = SettlementContract::getDataForRender($request);

        if ($permissions['is_all_company'] || $permissions['is_company']) {
            $params = compact([
                'commission_contracts', 'commission_invoices', 'commission_bills'
            ]);
        } else {
            $params = compact([
                'commission_contract_employees', 'commission_invoice_employees', 'commission_bill_employees'
            ]);
        }
        $params1 = compact([
            'revenue_contracts',
            'revenue_invoices',
            'revenue_bills',
            'support_accountings',
            // 'product_exports',
            // 'borrow_sells',
            'settlement_contracts',
            'permissions',
            'request'
        ]);
        $params = array_merge($params, $params1);

        $summaries = Cache::get('summaries');
        if ($reload == 'true' || !$summaries) {
            $contracts = AccountDetail::getRevenueAdContract($request, $permissions);
            $invoices = AccountDetail::getRevenueAdRuleContract($request, $permissions, 'invoiceable');
            $bills = AccountDetail::getRevenueAdRuleContract($request, $permissions, 'billable');
            $summaries = $contracts->union($invoices)->union($bills)->get()->unique('key_group');
            Cache::put('summaries', $summaries, now()->addMinutes($minute_cache));
        }

        $service = new RevenueContractService($params);
        $total = Cache::get('revenue_contract_total');
        if ($reload == 'true' || !$total) {
            $total = $service->summary($request, $summaries);
            Cache::put('revenue_contract_total', $total, now()->addMinutes($minute_cache));
        }

        $data = $service->render($summaries);

        $result = [
            'data' => $data,
            'total' => $total
        ];

        return $result;
    }

}

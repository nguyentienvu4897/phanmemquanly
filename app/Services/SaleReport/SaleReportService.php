<?php

namespace App\Services\SaleReport;

use App\Contract;
use App\Employee;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Accounting\DeclareDebtSupplierBeginning;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\EmployeeManageDepartment;
use App\Model\Common\EmployeeManagePart;
use App\Model\Common\Part;
use App\Model\Contract\BuyDebtContractBeginning;
use App\Model\Customers\WrAccountingService;
use App\Model\Customers\WrServiceContract;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Order\BuyContract2;
use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirm;
use App\Model\Order\InlandBuyContract;
use App\Model\Order\InlandBuyContractNew;
use App\Model\Sale\Customer;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Sale\LiquidationRecord;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceAccounting;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\InventoryDiscrepancyHandlingImport;
use App\Model\Warehouse\OrderImportRequest;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportRequest;
use Auth;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use Illuminate\Support\Facades\DB;
use stdClass;

class SaleReportService
{
    /**
     * @param $data
     * @param $type
     * @return string
     */
    public static function getSaleReportDataTable($data, $type)
    {
        $rows = '';
        if ($type == 'rule_contract') {
            foreach ($data['data'] as $item) {
                if (get_class($item) == Customer::class) {
                    $colspan = 5;
                    $rows .= '<tr>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . $item->number_order . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold" colspan="' . $colspan . '">' . $item->code . " - " . str_replace('&',
                            ' &amp; ', $item->fullname) . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item->total_debt_1311_begin != 0 ? ($item->total_debt_1311_begin) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item->total_payable != 0  ? ($item->total_payable) : '-')  . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item->adjust_debt != 0  ? ($item->adjust_debt) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item->total_payable + $item->adjust_debt) != 0 ? ($item->total_payable + $item->adjust_debt) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item->total_returned != 0 ? ($item->total_returned) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item->total_paid != 0 ? ($item->total_paid) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item->adjust_has != 0 ? ($item->adjust_has) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item->adjust_has + $item->total_paid + $item->total_returned) != 0 ? ($item->adjust_has + $item->total_paid + $item->total_returned) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item->total_debt_1311 != 0 ? ($item->total_debt_1311) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item->amount_left_to_pay) . '</td>';
                    $rows .= '</tr>';
                } elseif (get_class($item) == Contract::class) {
                    $rows .= '<tr>';
                    $rows .= '<td style="border:1px solid black; text-align: left" >' . $item->number_order . '</td>';
                    $rows .= '<td style="border:1px solid black" >' .  str_replace('&',
                            ' &amp; ', $item->code) . '</td>';
                    $rows .= '<td style="border:1px solid black">' . ($item->employee_create->info->department ? $item->employee_create->info->department->name : '') . '</td>';
                    $rows .= '<td style="border:1px solid black" >' . ($item->employee_create->info->part ? $item->employee_create->info->part->name : '') . '</td>';
                    $rows .= '<td style="border:1px solid black">' . ($item->employee_create->info->fullname) . '</td>';
                    $rows .= '<td style="border:1px solid black"></td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' .($item->total_debt_1311_begin != 0 ? ($item->total_debt_1311_begin) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right">' .($item->total_payable != 0  ? ($item->total_payable) : '-')  . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' .($item->adjust_debt != 0  ? ($item->adjust_debt) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . (($item->total_payable + $item->adjust_debt) != 0 ? ($item->total_payable + $item->adjust_debt) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->total_returned != 0 ? ($item->total_returned) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->total_paid != 0 ? ($item->total_paid) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->adjust_has != 0 ? ($item->adjust_has) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . (($item->adjust_has + $item->total_paid + $item->total_returned) != 0 ? ($item->adjust_has + $item->total_paid + $item->total_returned) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->total_debt_1311 != 0 ? ($item->total_debt_1311) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->amount_left_to_pay) . '</td>';
                    $rows .= '</tr>';
                } else {
                    if($item->invoiceable) {
                        $invoice_code = $item->invoiceable->code;
                        if($item->invoiceable->product_export_request) {
                            $invoice_code = $invoice_code. "(".$item->invoiceable->product_export_request->code.")";
                        }
                    } else {
                        $invoice_code = '';
                    }
                    $rows .= '<tr>';
                    $rows .= '<td style="border:1px solid black; text-align: left" >' . $item->number_order . '</td>';
                    $rows .= '<td style="border:1px solid black; color: #007bff;" >' . str_replace('&',
                            ' &amp; ', $invoice_code)  . '</td>';
                    $rows .= '<td style="border:1px solid black">' . ($item->invoiceable ? ($item->invoiceable->employee_create->info->department ? $item->invoiceable->employee_create->info->department->name : '') : '') . '</td>';
                    $rows .= '<td style="border:1px solid black" >' . ($item->invoiceable ? ($item->invoiceable->employee_create->info->part ? $item->invoiceable->employee_create->info->part->name : '') : '') . '</td>';
                    $rows .= '<td style="border:1px solid black">' . ($item->invoiceable ? $item->invoiceable->employee_create->info->fullname : '') . '</td>';
                    $rows .= '<td style="border:1px solid black">' . (Carbon::parse($item->invoiceable->approved_time)->format('d/m/Y'))  . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' .($item->total_debt_1311_begin != 0 ? ($item->total_debt_1311_begin) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right">' .($item->total_payable != 0  ? ($item->total_payable) : '-')  . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' .($item->adjust_debt != 0  ? ($item->adjust_debt) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . (($item->total_payable + $item->adjust_debt) != 0 ? ($item->total_payable + $item->adjust_debt) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->total_returned != 0 ? ($item->total_returned) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->total_paid != 0 ? ($item->total_paid) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->adjust_has != 0 ? ($item->adjust_has) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . (($item->adjust_has + $item->total_paid + $item->total_returned) != 0 ? ($item->adjust_has + $item->total_paid + $item->total_returned) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->total_debt_1311 != 0 ? ($item->total_debt_1311) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->amount_left_to_pay) . '</td>';
                    $rows .= '</tr>';
                }
            }
        } else if ($type == 'debt_detail') {
            foreach ($data['data'] as $item) {
                if (isset($item['is_parent'])) {
                    $colspan = 4;
                    $rows .= '<tr>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . $item['number_order'] . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold" colspan="' . $colspan . '">' . $item['code'] . " - " . str_replace('&','&amp;', $item['fullname']) . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item['total_debt_1311_begin'] != 0 ? ($item['total_debt_1311_begin']) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item['total_payable'] != 0  ? ($item['total_payable']) : '-')  . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item['adjust_debt'] != 0  ? ($item['adjust_debt']) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item['total_payable'] + $item['adjust_debt']) != 0 ? ($item['total_payable'] + $item['adjust_debt']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['total_returned'] != 0 ? ($item['total_returned']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['total_paid'] != 0 ? ($item['total_paid']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['adjust_has'] != 0 ? ($item['adjust_has']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item['adjust_has'] + $item['total_paid'] + $item['total_returned']) != 0 ? ($item['adjust_has'] + $item['total_paid'] + $item['total_returned']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['total_debt_1311'] != 0 ? ($item['total_debt_1311']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['amount_left_to_pay']) . '</td>';
                    $rows .= '</tr>';
                }
                else {
                    $rows .= '<tr>';
                    $rows .= '<td style="border:1px solid black; text-align: left" >' . $item['number_order'] . '</td>';
                    $rows .= '<td style="border:1px solid black; color: #007bff;" >' . ($item['contractable_code'] ? str_replace('&',
                            ' &amp; ', $item['contractable_code']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black">' . ($item['contractable_code'] ? ($item['department_name'] ? $item['department_name'] : '-') : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black" >' . ($item['contractable_code'] ? ($item['part_name'] ? $item['part_name'] : '-') : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black">' . ($item['contractable_code'] ? $item['employee_fullname'] : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' .($item['total_debt_1311_begin'] != 0 ? ($item['total_debt_1311_begin']) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right">' .($item['total_payable'] != 0  ? ($item['total_payable']) : '-')  . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' .($item['adjust_debt'] != 0  ? ($item['adjust_debt']) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . (($item['total_payable'] + $item['adjust_debt']) != 0 ? ($item['total_payable'] + $item['adjust_debt']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item['total_returned'] != 0 ? ($item['total_returned']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item['total_paid'] != 0 ? ($item['total_paid']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item['adjust_has'] != 0 ? ($item['adjust_has']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . (($item['adjust_has'] + $item['total_paid'] + $item['total_returned']) != 0 ? ($item['adjust_has'] + $item['total_paid'] + $item['total_returned']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item['total_debt_1311'] != 0 ? ($item['total_debt_1311']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item['amount_left_to_pay']) . '</td>';
                    $rows .= '</tr>';
                }
            }
        } else {
            foreach ($data['data'] as $item) {
                if (get_class($item) == Customer::class || get_class($item) == Employee::class) {
                    $colspan = 2;
                    $rows .= '<tr>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . $item->number_order . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold" colspan="' . $colspan . '">' . $item->code . " - " . str_replace('&','&amp;', $item->fullname) . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item->total_debt_1311_begin != 0 ? ($item->total_debt_1311_begin) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item->total_payable != 0  ? ($item->total_payable) : '-')  . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item->adjust_debt != 0  ? ($item->adjust_debt) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item->total_payable + $item->adjust_debt) != 0 ? ($item->total_payable + $item->adjust_debt) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item->total_returned != 0 ? ($item->total_returned) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item->total_paid != 0 ? ($item->total_paid) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item->adjust_has != 0 ? ($item->adjust_has) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item->adjust_has + $item->total_paid + $item->total_returned) != 0 ? ($item->adjust_has + $item->total_paid + $item->total_returned) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item->total_debt_1311 != 0 ? ($item->total_debt_1311) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item->amount_left_to_pay) . '</td>';
                    $rows .= '</tr>';
                }
                else {
                    $rows .= '<tr>';
                    $rows .= '<td style="border:1px solid black; text-align: left" >' . $item->number_order . '</td>';
                    $rows .= '<td style="border:1px solid black; color: #007bff;" >' . ($item->contractable ? str_replace('&', ' &amp; ', $item->contractable->code) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black;" >' . (isset($item->customer) ? str_replace('&', ' &amp; ', $item->customer->code) .' - '. str_replace('&', ' &amp; ', $item->customer->fullname) : ''). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' .($item->total_debt_1311_begin != 0 ? ($item->total_debt_1311_begin) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' .($item->total_payable != 0  ? ($item->total_payable) : '-')  . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' .($item->adjust_debt != 0  ? ($item->adjust_debt) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . (($item->total_payable + $item->adjust_debt) != 0 ? ($item->total_payable + $item->adjust_debt) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->total_returned != 0 ? ($item->total_returned) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->total_paid != 0 ? ($item->total_paid) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->adjust_has != 0 ? ($item->adjust_has) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . (($item->adjust_has + $item->total_paid + $item->total_returned) != 0 ? ($item->adjust_has + $item->total_paid + $item->total_returned) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->total_debt_1311 != 0 ? ($item->total_debt_1311) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->amount_left_to_pay) . '</td>';
                    $rows .= '</tr>';
                }
            }
        }

        $date_export_td = '';
        $colspan_total = 2;
        if($type == 'rule_contract') {
            $date_export_td .= '<td style="text-align: center; border: 1px solid black; width: 250px" rowspan="2"><b>Phòng ban</b></td>';
            $date_export_td .= '<td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Bộ phận</b></td>';
            $date_export_td .= '<td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>NVKD</b></td>';
            $date_export_td .= '<td style="text-align: center; border: 1px solid black; width: 200px"><b>Ngày xuất</b></td>';
            $colspan_total = 6;
        } else if($type == 'debt_detail') {
            $date_export_td .= '<td style="text-align: center; border: 1px solid black; width: 250px" rowspan="2"><b>Phòng ban</b></td>';
            $date_export_td .= '<td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Bộ phận</b></td>';
            $date_export_td .= '<td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>NVKD</b></td>';
            $colspan_total = 5;
        } else {
            $date_export_td .= '<td style="text-align: center; border: 1px solid black; width: 300px" rowspan="2"><b>Khách hàng</b></td>';
            $colspan_total = 3;
        }

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" rowspan="2"><b>Đơn hàng/Hợp đồng</b></td>
                    '.$date_export_td.'
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số dư đầu kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" colspan="3"><b>Phát sinh tăng trong kì</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 400px" colspan="4"><b>Phát sinh giảm trong kì</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Trả lại tiền thừa</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số dư cuối kỳ</b></td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Hàng hóa/Dịch vụ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Điều chỉnh công nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Cộng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Nhập trả lại</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Đã thanh toán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Điều chỉnh công nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Cộng</b></td>
                </tr>
                <tr>
                    <td style="border:1px solid black; text-align: center" colspan="'.$colspan_total.'"><b>Tổng cộng</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['dept_begin'] != 0 ? $data['dept_begin'] : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['summary']['total_payable'] != 0 ? $data['summary']['total_payable'] : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['summary']['adjust_debt'] != 0 ? $data['summary']['adjust_debt'] : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . (($data['summary']['adjust_debt'] + $data['summary']['total_payable']) != 0 ? ($data['summary']['adjust_debt'] + $data['summary']['total_payable']) : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['summary']['total_returned'] != 0 ? $data['summary']['total_returned'] : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['summary']['total_paid'] != 0 ? $data['summary']['total_paid'] : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['summary']['adjust_has'] != 0 ? $data['summary']['adjust_has'] : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . (($data['summary']['total_returned'] + $data['summary']['total_paid'] + $data['summary']['adjust_has']) != 0 ? ($data['summary']['total_returned'] + $data['summary']['total_paid'] + $data['summary']['adjust_has']) : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['summary']['total_debt_1311'] != 0 ? $data['summary']['total_debt_1311'] : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . (($data['summary']['amount_left_to_pay'] + $data['dept_begin']) != 0 ? ($data['summary']['amount_left_to_pay'] + $data['dept_begin']) : '-') . '</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }



    /**
     * @param $data
     * @param $type
     * @return string
     */
    public static function getSaleReportSupplierDataTable($data)
    {
        $rows = '';
        foreach ($data['data'] as $item) {
            if (get_class($item) == Supplier::class || get_class($item) == Employee::class) {
                $colspan = 2;
                $rows .= '<tr>';
                $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . $item->number_order . '</td>';
                $rows .= '<td style="border:1px solid black; font-weight: bold" colspan="' . $colspan . '">' . $item->code . " - " . str_replace('&','&amp;', $item->fullname) . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item->total_debt_1311_begin != 0 ? ($item->total_debt_1311_begin) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item->total_payable != 0  ? ($item->total_payable) : '-')  . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item->adjust_debt_has != 0  ? ($item->adjust_debt_has) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item->total_payable + $item->adjust_debt_has) != 0 ? ($item->total_payable + $item->adjust_debt_has) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item->total_returned_debt != 0 ? ($item->total_returned_debt) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item->total_paid != 0 ? ($item->total_paid) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item->adjust_debt != 0 ? ($item->adjust_debt) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item->total_returned_debt + $item->adjust_debt + $item->total_paid) != 0 ? ($item->total_returned_debt + $item->adjust_debt + $item->total_paid) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item->amount_left_to_pay) . '</td>';
                $rows .= '</tr>';
            }
            else {
                $rows .= '<tr>';
                $rows .= '<td style="border:1px solid black; text-align: left" >' . $item->number_order . '</td>';
                $rows .= '<td style="border:1px solid black; color: #007bff;" >' . ($item->contractable ? str_replace('&',
                        ' &amp; ', $item->contractable->code) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black">' . ($item->contractable ? $item->contractable->employee_create->info->fullname : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right" >' .($item->total_debt_1311_begin != 0 ? ($item->total_debt_1311_begin) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right">' .($item->total_payable != 0  ? ($item->total_payable) : '-')  . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right;" >' .($item->adjust_debt_has != 0  ? ($item->adjust_debt_has) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right;" >' . (($item->total_payable + $item->adjust_debt_has) != 0 ? ($item->total_payable + $item->adjust_debt_has) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right;" >' . ($item->total_returned_debt != 0 ? ($item->total_returned_debt) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right;" >' . ($item->total_paid != 0 ? ($item->total_paid) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right;" >' . ($item->adjust_debt != 0 ? ($item->adjust_debt) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right;" >' . (($item->total_returned_debt + $item->adjust_debt + $item->total_paid) != 0 ? ($item->total_returned_debt + $item->adjust_debt + $item->total_paid) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right;" >' . ($item->amount_left_to_pay) . '</td>';
                $rows .= '</tr>';
            }
        }

        $date_export_td = '';
        $date_export_td .= '<td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Nhân viên</b></td>';
        $colspan_total = 3;

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" rowspan="2"><b>Hợp đồng</b></td>
                    '.$date_export_td.'
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số phải trả đầu kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" colspan="3"><b>Phát sinh mua trong kỳ (PS tăng)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 400px" colspan="4"><b>Số tiền đã thanh toán trong kỳ (PS giảm)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số phải trả cuối kỳ</b></td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Hàng hóa/Dịch vụ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Điều chỉnh công nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Cộng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Xuất trả lại</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Đã thanh toán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Điều chỉnh công nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Cộng</b></td>
                </tr>
                <tr>
                    <td style="border:1px solid black; text-align: center" colspan="'.$colspan_total.'"><b>Tổng cộng</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['dept_begin'] != 0 ? $data['dept_begin'] : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['summary']['total_payable'] != 0 ? $data['summary']['total_payable'] : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['summary']['adjust_debt_has'] != 0 ? $data['summary']['adjust_debt_has'] : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . (($data['summary']['adjust_debt_has'] + $data['summary']['total_payable']) != 0 ? ($data['summary']['adjust_debt_has'] + $data['summary']['total_payable']) : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['summary']['total_returned_debt'] != 0 ? $data['summary']['total_returned_debt'] : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['summary']['total_paid'] != 0 ? $data['summary']['total_paid'] : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['summary']['adjust_debt'] != 0 ? $data['summary']['adjust_debt'] : '-') . '</b></td>

                    <td style="border:1px solid black;text-align: right"><b>' . (($data['summary']['total_returned_debt'] + $data['summary']['total_paid'] + $data['summary']['adjust_debt']) != 0 ? ($data['summary']['total_returned_debt'] + $data['summary']['total_paid'] + $data['summary']['adjust_debt']) : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . (($data['summary']['amount_left_to_pay'] + $data['dept_begin']) != 0 ? ($data['summary']['amount_left_to_pay'] + $data['dept_begin']) : '-') . '</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

     /**
     * @param $data
     * @param $type
     * @return string
     */
    public static function getSaleNationReportSupplierDataTable($data)
    {
        $rows = '';
        $num = 0;
        foreach ($data['data'] as $ik => $item) {
            $num = $num + 1;
            $rowNumber = $ik + 1;
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . $rowNumber . '</td>';
            $rows .= '<td style="border:1px solid black; font-weight: bold" colspan="4">' . $item['supplier']['code'] . " - " . str_replace('&','&amp;', $item['supplier']['fullname']) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item['total_debt_1311_begin'] != 0 ? ($item['total_debt_1311_begin']) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item['total_payable'] != 0  ? ($item['total_payable']) : '-')  . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item['adjust_debt_has'] != 0  ? ($item['adjust_debt_has']) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['total_adjust_debt_has'] != 0 ? $item['total_adjust_debt_has'] : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['total_returned_debt'] != 0 ? ($item['total_returned_debt']) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['total_paid'] != 0 ? ($item['total_paid']) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['adjust_debt'] != 0 ? ($item['adjust_debt']) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item['total_return']) != 0 ? ($item['total_return']) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item['amount_left_to_pay']) ? $item['amount_left_to_pay'] : '-') . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item['amount_left_to_exchange']) ? $item['amount_left_to_exchange'] : '-') . '</td>';
            $rows .= '</tr>';

            foreach ($item['contracts'] as $ck => $c) {
                $num = $num + 1;
                $rowNumberC = $ck + 1;
                $rows .= '<tr>';
                $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . $rowNumber . '.' . $rowNumberC . '</td>';
                $rows .= '<td style="border:1px solid black; font-weight: bold">' . $c['contractable']['code'] . '</td>';
                $rows .= '<td style="border:1px solid black; font-weight: bold">' . ($c['contractable'] ? $c['contractable']['employee_create']['info']['fullname'] : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; font-weight: bold">' . ($c['currency'] ? $c['currency']['name'] : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($c['exchange_rate'] != 0 ? ($c['exchange_rate']) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($c['total_debt_1311_begin'] != 0 ? ($c['total_debt_1311_begin']) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($c['total_payable'] != 0  ? ($c['total_payable']) : '-')  . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($c['adjust_debt_has'] != 0  ? ($c['adjust_debt_has']) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['total_adjust_debt_has'] != 0 ? $c['total_adjust_debt_has'] : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['total_returned_debt'] != 0 ? ($c['total_returned_debt']) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['total_paid'] != 0 ? ($c['total_paid']) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['adjust_debt'] != 0 ? ($c['adjust_debt']) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($c['total_return']) != 0 ? ($c['total_return']) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($c['amount_left_to_pay']) ? $c['amount_left_to_pay'] : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($c['amount_left_to_exchange']) ? $c['amount_left_to_exchange'] : '-') . '</td>';
                $rows .= '</tr>';
            }
        }

        // $date_export_td = '';
        // $date_export_td .= '<td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Nhân viên</b></td>';
        $colspan_total = 5;

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" rowspan="2"><b>Hợp đồng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Nhân viên</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" rowspan="2"><b>Loại tiền</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" rowspan="2"><b>Tỷ giá</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số phải trả đầu kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" colspan="3"><b>Phát sinh mua trong kỳ (PS tăng)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 400px" colspan="4"><b>Số tiền đã thanh toán trong kỳ (PS giảm)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số phải trả cuối kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Quy đổi (VNĐ)</b></td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Hàng hóa/Dịch vụ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Điều chỉnh công nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Cộng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Xuất trả lại</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Đã thanh toán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Điều chỉnh công nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Cộng</b></td>
                </tr>
                <tr>
                    <td style="border:1px solid black; text-align: center" colspan="'.$colspan_total.'"><b>Tổng cộng</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['summary']['dept_begin'] != 0 ? $data['summary']['dept_begin'] : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['summary']['total_payable'] != 0 ? $data['summary']['total_payable'] : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['summary']['adjust_debt_has'] != 0 ? $data['summary']['adjust_debt_has'] : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . (($data['summary']['total_adjust_debt_has']) != 0 ? ($data['summary']['total_adjust_debt_has']) : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['summary']['total_returned_debt'] != 0 ? $data['summary']['total_returned_debt'] : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['summary']['total_paid'] != 0 ? $data['summary']['total_paid'] : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . ($data['summary']['adjust_debt'] != 0 ? $data['summary']['adjust_debt'] : '-') . '</b></td>

                    <td style="border:1px solid black;text-align: right"><b>' . (($data['summary']['total_return']) != 0 ? ($data['summary']['total_return']) : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . (($data['summary']['amount_left_to_pay']) != 0 ? ($data['summary']['amount_left_to_pay']) : '-') . '</b></td>
                    <td style="border:1px solid black;text-align: right"><b>' . (($data['summary']['amount_left_to_exchange']) != 0 ? ($data['summary']['amount_left_to_exchange']) : '-') . '</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';
        return [
            'html' => $result,
            'num' => $num
        ];
    }

    /**
     * @param $data
     * @param $type
     * @return string
     */
    public static function getCompareSaleReportSupplierDataTable($data)
    {
        $rows = '';
        $num = 0;
        foreach ($data['data'] as $itk => $item) {
            $num = $num + 1;
            $rowNumber = $itk + 1;
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . $rowNumber . '</td>';
            $rows .= '<td style="border:1px solid black; font-weight: bold" colspan="3">' . $item['supplier']['code'] . " - " . str_replace('&','&amp;', $item['supplier']['fullname']) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item['total_debt_1311_begin'] != 0 ? ($item['total_debt_1311_begin']) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item['total_payable'] != 0  ? ($item['total_payable']) : '-')  . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item['adjust_debt_has'] != 0  ? ($item['adjust_debt_has']) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['total_adjust_debt_has'] != 0 ? $item['total_adjust_debt_has'] : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['total_returned_debt'] != 0 ? ($item['total_returned_debt']) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['total_paid'] != 0 ? ($item['total_paid']) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['adjust_debt'] != 0 ? ($item['adjust_debt']) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item['total_return']) != 0 ? ($item['total_return']) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item['amount_left_to_pay']) ? $item['amount_left_to_pay'] : '-') . '</td>';
            $rows .= '</tr>';

            foreach ($item['contracts'] as $ck => $c) {
                $num = $num + 1;
                $rowNumberC = $ck + 1;
                $rows .= '<tr>';
                $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . $rowNumber . '.' . $rowNumberC . '</td>';
                $rows .= '<td style="border:1px solid black; font-weight: bold" colspan="3">' . $c['contractable']['code'] . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($c['total_debt_1311_begin'] != 0 ? ($c['total_debt_1311_begin']) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($c['total_payable'] != 0  ? ($c['total_payable']) : '-')  . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($c['adjust_debt_has'] != 0  ? ($c['adjust_debt_has']) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['total_adjust_debt_has'] != 0 ? $c['total_adjust_debt_has'] : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['total_returned_debt'] != 0 ? ($c['total_returned_debt']) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['total_paid'] != 0 ? ($c['total_paid']) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['adjust_debt'] != 0 ? ($c['adjust_debt']) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($c['total_return']) != 0 ? ($c['total_return']) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($c['amount_left_to_pay']) ? $c['amount_left_to_pay'] : '-') . '</td>';
                $rows .= '</tr>';

                foreach ($c['invoiceable'] as $ik => $i) {
                    $num = $num + 1;
                    $rowNumberI = $ik + 1;
                    $rows .= '<tr>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . $rowNumber . '.' . $rowNumberC . '.' . $rowNumberI . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold">' . $i['date'] . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold">' . $i['invoiceable']['code'] . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold">' . (($i['note'] ?? '') ? $i['note'] : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($i['total_debt_1311_begin'] != 0 ? ($i['total_debt_1311_begin']) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($i['total_payable'] != 0  ? ($i['total_payable']) : '-')  . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($i['adjust_debt_has'] != 0  ? ($i['adjust_debt_has']) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($i['total_adjust_debt_has'] != 0 ? $i['total_adjust_debt_has'] : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($i['total_returned_debt'] != 0 ? ($i['total_returned_debt']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($i['total_paid'] != 0 ? ($i['total_paid']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($i['adjust_debt'] != 0 ? ($i['adjust_debt']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($i['total_return']) != 0 ? ($i['total_return']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($i['amount_left_to_pay']) ? $i['amount_left_to_pay'] : '-') . '</td>';
                    $rows .= '</tr>';
                }
            }
        }

        // $date_export_td = '';
        // $date_export_td .= '<td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Nhân viên</b></td>';
        $colspan_total = 5;

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" rowspan="2"><b>Ngày chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Số chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" rowspan="2"><b>Diễn giải</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số phải trả đầu kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" colspan="3"><b>Phát sinh mua trong kỳ (PS tăng)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 400px" colspan="4"><b>Số tiền đã thanh toán trong kỳ (PS giảm)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số phải trả cuối kỳ</b></td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Hàng hóa/Dịch vụ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Điều chỉnh công nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Cộng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Xuất trả lại</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Đã thanh toán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Điều chỉnh công nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Cộng</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';
        return [
            'html' => $result,
            'num' => $num
        ];
    }

    /**
     * @param $data
     * @param $type
     * @return string
     */
    public static function printCompareSaleReportSupplierDataTable($data)
    {
        $rows = '';
        $num = 0;
        foreach ($data as $itk => $item) {
            $num = $num + 1;
            $rowNumber = $itk + 1;
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . $rowNumber . '</td>';
            $rows .= '<td style="border:1px solid black; font-weight: bold" colspan="3">' . $item['supplier']['code'] . " - " . str_replace('&','&amp;', $item['supplier']['fullname']) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item['total_debt_1311_begin'] != 0 ? formatCurrency($item['total_debt_1311_begin']) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item['total_payable'] != 0  ? formatCurrency($item['total_payable']) : '-')  . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item['adjust_debt_has'] != 0  ? formatCurrency($item['adjust_debt_has']) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['total_adjust_debt_has'] != 0 ? formatCurrency($item['total_adjust_debt_has']) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['total_returned_debt'] != 0 ? formatCurrency($item['total_returned_debt']) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['total_paid'] != 0 ? formatCurrency($item['total_paid']) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['adjust_debt'] != 0 ? formatCurrency($item['adjust_debt']) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item['total_return']) != 0 ? formatCurrency($item['total_return']) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item['amount_left_to_pay']) ? formatCurrency($item['amount_left_to_pay']) : '-') . '</td>';
            $rows .= '</tr>';

            foreach ($item['contracts'] as $ck => $c) {
                $num = $num + 1;
                $rowNumberC = $ck + 1;
                $rows .= '<tr>';
                $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . $rowNumber . '.' . $rowNumberC . '</td>';
                $rows .= '<td style="border:1px solid black; font-weight: bold" colspan="3">' . $c['contractable']['code'] . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($c['total_debt_1311_begin'] != 0 ? formatCurrency($c['total_debt_1311_begin']) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($c['total_payable'] != 0  ? formatCurrency($c['total_payable']) : '-')  . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($c['adjust_debt_has'] != 0  ? formatCurrency($c['adjust_debt_has']) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['total_adjust_debt_has'] != 0 ? formatCurrency($c['total_adjust_debt_has']) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['total_returned_debt'] != 0 ? formatCurrency($c['total_returned_debt']) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['total_paid'] != 0 ? formatCurrency($c['total_paid']) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['adjust_debt'] != 0 ? formatCurrency($c['adjust_debt']) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($c['total_return']) != 0 ? formatCurrency($c['total_return']) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($c['amount_left_to_pay']) ? formatCurrency($c['amount_left_to_pay']) : '-') . '</td>';
                $rows .= '</tr>';

                foreach ($c['invoiceable'] as $ik => $i) {
                    $num = $num + 1;
                    $rowNumberI = $ik + 1;
                    $rows .= '<tr>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . $rowNumber . '.' . $rowNumberC . '.' . $rowNumberI . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold">' . $i['date'] . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold">' . $i['invoiceable']['code'] . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold">' . (($i['note'] ?? '') ? $i['note'] : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($i['total_debt_1311_begin'] != 0 ? formatCurrency($i['total_debt_1311_begin']) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($i['total_payable'] != 0  ? formatCurrency($i['total_payable']) : '-')  . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($i['adjust_debt_has'] != 0  ? formatCurrency($i['adjust_debt_has']) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($i['total_adjust_debt_has'] != 0 ? formatCurrency($i['total_adjust_debt_has']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($i['total_returned_debt'] != 0 ? formatCurrency($i['total_returned_debt']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($i['total_paid'] != 0 ? formatCurrency($i['total_paid']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($i['adjust_debt'] != 0 ? formatCurrency($i['adjust_debt']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($i['total_return']) != 0 ? formatCurrency($i['total_return']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($i['amount_left_to_pay']) ? formatCurrency($i['amount_left_to_pay']) : '-') . '</td>';
                    $rows .= '</tr>';
                }
            }
        }

        // $date_export_td = '';
        // $date_export_td .= '<td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Nhân viên</b></td>';
        $colspan_total = 5;

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" rowspan="2"><b>Ngày chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Số chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" rowspan="2"><b>Diễn giải</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số phải trả đầu kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" colspan="3"><b>Phát sinh mua trong kỳ (PS tăng)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 400px" colspan="4"><b>Số tiền đã thanh toán trong kỳ (PS giảm)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số phải trả cuối kỳ</b></td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Hàng hóa/Dịch vụ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Điều chỉnh công nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Cộng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Xuất trả lại</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Đã thanh toán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Điều chỉnh công nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Cộng</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';
        return [
            'html' => $result,
            'num' => $num
        ];
    }

    /**
     * @param $data
     * @param $type
     * @return string
     */
    public static function getCompareNationSaleReportSupplierDataTable($data)
    {
        $rows = '';
        $num = 0;
        foreach ($data['data'] as $itk => $item) {
            $num = $num + 1;
            $rowNumber = $itk + 1;
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . $rowNumber . '</td>';
            $rows .= '<td style="border:1px solid black; font-weight: bold" colspan="5">' . $item['supplier']['code'] . " - " . str_replace('&','&amp;', $item['supplier']['fullname']) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item['total_debt_1311_begin'] != 0 ? ($item['total_debt_1311_begin']) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item['total_payable'] != 0  ? ($item['total_payable']) : '-')  . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item['adjust_debt_has'] != 0  ? ($item['adjust_debt_has']) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['total_adjust_debt_has'] != 0 ? ($item['total_adjust_debt_has']) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['total_returned_debt'] != 0 ? ($item['total_returned_debt']) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['total_paid'] != 0 ? ($item['total_paid']) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['adjust_debt'] != 0 ? ($item['adjust_debt']) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item['total_return']) != 0 ? ($item['total_return']) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item['amount_left_to_pay']) ? ($item['amount_left_to_pay']) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item['amount_left_to_exchange']) ? ($item['amount_left_to_exchange']) : '-') . '</td>';
            $rows .= '</tr>';

            foreach ($item['contracts'] as $ck => $c) {
                $num = $num + 1;
                $rowNumberC = $ck + 1;
                $rows .= '<tr>';
                $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . $rowNumber . '.' . $rowNumberC . '</td>';
                $rows .= '<td style="border:1px solid black; font-weight: bold" colspan="3">' . $c['contractable']['code'] . '</td>';
                $rows .= '<td style="border:1px solid black; font-weight: bold">' . $c['currency']['name'] . '</td>';
                $rows .= '<td style="border:1px solid black; font-weight: bold">' . $c['exchange_rate'] . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($c['total_debt_1311_begin'] != 0 ? ($c['total_debt_1311_begin']) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($c['total_payable'] != 0  ? ($c['total_payable']) : '-')  . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($c['adjust_debt_has'] != 0  ? ($c['adjust_debt_has']) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['total_adjust_debt_has'] != 0 ? ($c['total_adjust_debt_has']) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['total_returned_debt'] != 0 ? ($c['total_returned_debt']) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['total_paid'] != 0 ? ($c['total_paid']) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['adjust_debt'] != 0 ? ($c['adjust_debt']) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($c['total_return']) != 0 ? ($c['total_return']) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($c['amount_left_to_pay']) ? ($c['amount_left_to_pay']) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($c['amount_left_to_exchange']) ? ($c['amount_left_to_exchange']) : '-') . '</td>';
                $rows .= '</tr>';

                foreach ($c['invoiceable'] as $ik => $i) {
                    $num = $num + 1;
                    $rowNumberI = $ik + 1;
                    $rows .= '<tr>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . $rowNumber . '.' . $rowNumberC . '.' . $rowNumberI . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold">' . $i['date'] . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold">' . $i['invoiceable']['code'] . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold">' . (($i['note'] ?? '') ? $i['note'] : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold">' . $i['currency']['name'] . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold">' . $i['exchange_rate'] . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($i['total_debt_1311_begin'] != 0 ? ($i['total_debt_1311_begin']) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($i['total_payable'] != 0  ? ($i['total_payable']) : '-')  . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($i['adjust_debt_has'] != 0  ? ($i['adjust_debt_has']) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($i['total_adjust_debt_has'] != 0 ? ($i['total_adjust_debt_has']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($i['total_returned_debt'] != 0 ? ($i['total_returned_debt']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($i['total_paid'] != 0 ? ($i['total_paid']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($i['adjust_debt'] != 0 ? ($i['adjust_debt']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($i['total_return']) != 0 ? ($i['total_return']) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($i['amount_left_to_pay']) ? ($i['amount_left_to_pay']) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($i['amount_left_to_exchange']) ? ($i['amount_left_to_exchange']) : '-') . '</td>';
                    $rows .= '</tr>';
                }
            }
        }

        // $date_export_td = '';
        // $date_export_td .= '<td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Nhân viên</b></td>';
        $colspan_total = 5;

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" rowspan="2"><b>Ngày chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Số chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" rowspan="2"><b>Diễn giải</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 80px" rowspan="2"><b>Loại tiền</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Tỷ giá</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số phải trả đầu kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" colspan="3"><b>Phát sinh mua trong kỳ (PS tăng)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 400px" colspan="4"><b>Số tiền đã thanh toán trong kỳ (PS giảm)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số phải trả cuối kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Quy đổi (VNĐ)</b></td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Hàng hóa/Dịch vụ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Điều chỉnh công nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Cộng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Xuất trả lại</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Đã thanh toán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Điều chỉnh công nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Cộng</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';
        return [
            'html' => $result,
            'num' => $num
        ];
    }

    /**
     * @param $data
     * @param $type
     * @return string
     */
    public static function printCompareNationSaleReportSupplierDataTable($data)
    {
        $rows = '';
        $num = 0;
        foreach ($data as $itk => $item) {
            $num = $num + 1;
            $rowNumber = $itk + 1;
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . $rowNumber . '</td>';
            $rows .= '<td style="border:1px solid black; font-weight: bold" colspan="5">' . $item['supplier']['code'] . " - " . str_replace('&','&amp;', $item['supplier']['fullname']) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item['total_debt_1311_begin'] != 0 ? formatCurrency($item['total_debt_1311_begin'], 2) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item['total_payable'] != 0  ? formatCurrency($item['total_payable'], 2) : '-')  . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($item['adjust_debt_has'] != 0  ? formatCurrency($item['adjust_debt_has'], 2) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['total_adjust_debt_has'] != 0 ? formatCurrency($item['total_adjust_debt_has'], 2) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['total_returned_debt'] != 0 ? formatCurrency($item['total_returned_debt'], 2) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['total_paid'] != 0 ? formatCurrency($item['total_paid'], 2) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($item['adjust_debt'] != 0 ? formatCurrency($item['adjust_debt'], 2) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item['total_return']) != 0 ? formatCurrency($item['total_return'], 2) : '-'). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item['amount_left_to_pay']) ? formatCurrency($item['amount_left_to_pay'], 2) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($item['amount_left_to_exchange']) ? formatCurrency($item['amount_left_to_exchange'], 2) : '-') . '</td>';
            $rows .= '</tr>';

            foreach ($item['contracts'] as $ck => $c) {
                $num = $num + 1;
                $rowNumberC = $ck + 1;
                $rows .= '<tr>';
                $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . $rowNumber . '.' . $rowNumberC . '</td>';
                $rows .= '<td style="border:1px solid black; font-weight: bold" colspan="3">' . $c['contractable']['code'] . '</td>';
                $rows .= '<td style="border:1px solid black; font-weight: bold">' . $c['currency']['name'] . '</td>';
                $rows .= '<td style="border:1px solid black; font-weight: bold">' . formatCurrency($c['exchange_rate'], 2) . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($c['total_debt_1311_begin'] != 0 ? formatCurrency($c['total_debt_1311_begin'], 2) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($c['total_payable'] != 0  ? formatCurrency($c['total_payable'], 2) : '-')  . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($c['adjust_debt_has'] != 0  ? formatCurrency($c['adjust_debt_has'], 2) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['total_adjust_debt_has'] != 0 ? formatCurrency($c['total_adjust_debt_has'], 2) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['total_returned_debt'] != 0 ? formatCurrency($c['total_returned_debt'], 2) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['total_paid'] != 0 ? formatCurrency($c['total_paid'], 2) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($c['adjust_debt'] != 0 ? formatCurrency($c['adjust_debt'], 2) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($c['total_return']) != 0 ? formatCurrency($c['total_return'], 2) : '-'). '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($c['amount_left_to_pay']) ? formatCurrency($c['amount_left_to_pay'], 2) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($c['amount_left_to_exchange']) ? formatCurrency($c['amount_left_to_exchange'], 2) : '-') . '</td>';
                $rows .= '</tr>';

                foreach ($c['invoiceable'] as $ik => $i) {
                    $num = $num + 1;
                    $rowNumberI = $ik + 1;
                    $rows .= '<tr>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold; text-align: left" >' . $rowNumber . '.' . $rowNumberC . '.' . $rowNumberI . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold">' . $i['date'] . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold">' . $i['invoiceable']['code'] . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold">' . (($i['note'] ?? '') ? $i['note'] : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold">' . $i['currency']['name'] . '</td>';
                    $rows .= '<td style="border:1px solid black; font-weight: bold">' . formatCurrency($i['exchange_rate'], 2) . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($i['total_debt_1311_begin'] != 0 ? formatCurrency($i['total_debt_1311_begin'], 2) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($i['total_payable'] != 0  ? formatCurrency($i['total_payable'], 2) : '-')  . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' .($i['adjust_debt_has'] != 0  ? formatCurrency($i['adjust_debt_has'], 2) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($i['total_adjust_debt_has'] != 0 ? formatCurrency($i['total_adjust_debt_has'], 2) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($i['total_returned_debt'] != 0 ? formatCurrency($i['total_returned_debt'], 2) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($i['total_paid'] != 0 ? formatCurrency($i['total_paid'], 2) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . ($i['adjust_debt'] != 0 ? formatCurrency($i['adjust_debt'], 2) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($i['total_return']) != 0 ? formatCurrency($i['total_return'], 2) : '-'). '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($i['amount_left_to_pay']) ? formatCurrency($i['amount_left_to_pay'], 2) : '-') . '</td>';
                    $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >' . (($i['amount_left_to_exchange']) ? formatCurrency($i['amount_left_to_exchange'], 2) : '-') . '</td>';
                    $rows .= '</tr>';
                }
            }
        }

        // $date_export_td = '';
        // $date_export_td .= '<td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Nhân viên</b></td>';
        $colspan_total = 5;

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 50px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" rowspan="2"><b>Ngày chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Số chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" rowspan="2"><b>Diễn giải</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 80px" rowspan="2"><b>Loại tiền</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px" rowspan="2"><b>Tỷ giá</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số phải trả đầu kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 300px" colspan="3"><b>Phát sinh mua trong kỳ (PS tăng)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 400px" colspan="4"><b>Số tiền đã thanh toán trong kỳ (PS giảm)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Số phải trả cuối kỳ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px" rowspan="2"><b>Quy đổi (VNĐ)</b></td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Hàng hóa/Dịch vụ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Điều chỉnh công nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Cộng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Xuất trả lại</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Đã thanh toán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Điều chỉnh công nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 100px"><b>Cộng</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';
        return [
            'html' => $result,
            'num' => $num
        ];
    }

    /**
     * @param $data
     * @return string
     */
    public static function getContractDetailtDataTable($data)
    {
        $rows = '';

        foreach ($data as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . $item->code . '</td>';
            $rows .= '<td style="border:1px solid black" >' . str_replace('&', ' &amp; ', $item->product_name ) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . ($item->quantity) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right">' . ($item->quantity * $item->price) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . ($item->exported_qty) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->exported_qty * $item->price) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . ($item->quantity - $item->exported_qty) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->quantity * $item->price - $item->exported_qty * $item->price) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: center" ></td>';
            $rows .= '<td style="border:1px solid black; text-align: center" ></td>';
            $rows .= '<td style="border:1px solid black; text-align: center" ></td>';

            $rows .= '</tr>';
        }

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 95px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Mã hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Tên hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" colspan="2"><b>Theo HĐ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" colspan="2"><b>Đã xuất</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" colspan="2"><b>Chưa xuất</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Ngày xuất</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Ngày bàn giao</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Biên bản bàn giao</b></td>
                </tr>

                <tr>
                    <td style="border: 1px solid black; text-align: center; width: 95px">SL</td>
                    <td style="border: 1px solid black; text-align: center; width: 200px">Giá trị</td>
                    <td style="border: 1px solid black; text-align: center; width: 200px">SL</td>
                    <td style="border: 1px solid black; text-align: center; width: 200px">Giá trị</td>
                    <td style="border: 1px solid black; text-align: center; width: 200px">SL</td>
                    <td style="border: 1px solid black; text-align: center; width: 200px">Giá trị</td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $result;
    }

    /**
     * @param $data
     * @return string
     */
    public static function getCompareCustomerDebtsDataTable($data)
    {
        $rows = '';

        foreach ($data['data'] as $item) {
            if($item->link) {
                $link = $item->code;
            } else {
                if(in_array($item->invoiceable_type, [ProductExport::class, ProductImport::class, BorrowSell::class]) || $item->detail_link ) {
                    $link = $item->invoiceable->code;
                } else if($item->detail_link) {
                    $link = $item->invoiceable->code;
                }
            }

            if(isset($item->date)) {
                $fontWeight = 'normal';
            }else {
                $fontWeight = 'bold';
            }

            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; font-weight: '.$fontWeight.'; text-align: left" >' . ($item->number_order) . '</td>';
            $rows .= '<td style="border:1px solid black" >'.($item->date ?? '').'</td>';
            $rows .= '<td style="border:1px solid black; font-weight: '.$fontWeight.'" >'.$link.'</td>';
            $rows .= '<td style="border:1px solid black" >'.($item->note ?? '').'</td>';
            $rows .= '<td style="border:1px solid black;text-align: right; font-weight: '.$fontWeight.'" >'.($item->total_debt_1311_begin != 0 ? formatCurrency($item->total_debt_1311_begin) : '-').'</td>';
            $rows .= '<td style="border:1px solid black;text-align: right; font-weight: '.$fontWeight.'" >'.($item->total_payable != 0 ? formatCurrency($item->total_payable) : '-').'</td>';
            $rows .= '<td style="border:1px solid black;text-align: right; font-weight: '.$fontWeight.'" >'.($item->adjust_debt != 0 ? formatCurrency($item->adjust_debt) : '-').'</td>';
            $rows .= '<td style="border:1px solid black;text-align: right; font-weight: '.$fontWeight.'" >'.($item->total_returned != 0 ? formatCurrency($item->total_returned) : '-').'</td>';
            $rows .= '<td style="border:1px solid black;text-align: right; font-weight: '.$fontWeight.'" >'.($item->total_paid != 0 ? formatCurrency($item->total_paid) : '-').'</td>';
            $rows .= '<td style="border:1px solid black;text-align: right; font-weight: '.$fontWeight.'" >'.($item->adjust_has != 0 ? formatCurrency($item->adjust_has) : '-').'</td>';
            $rows .= '<td style="border:1px solid black;text-align: right; font-weight: '.$fontWeight.'" >'.($item->total_debt_1311 != 0 ? formatCurrency($item->total_debt_1311) : '-').'</td>';
            $rows .= '<td style="border:1px solid black;text-align: right; font-weight: '.$fontWeight.'" >'.($item->amount_left_to_pay != 0 ? formatCurrency($item->amount_left_to_pay) : '-').'</td>';
            $rows .= '</tr>';
        }

        $result = '<table style="width: 100%; font-size: 14px;">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; white-space: normal; width: 50px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; white-space: normal; width: 100px" rowspan="2"><b>Ngày chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; white-space: normal; width: 250px" rowspan="2"><b>Số chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; white-space: normal; width: 100px" rowspan="2"><b>Diễn giải</b></td>
                    <td style="text-align: center; border: 1px solid black; white-space: normal; width: 100px" rowspan="2"><b>Số dư đầu kì</b></td>
                    <td style="text-align: center; border: 1px solid black; white-space: normal; width: 200px" colspan="2"><b>Phát sinh tăng trong kì</b></td>
                    <td style="text-align: center; border: 1px solid black; white-space: normal; width: 300px" colspan="3"><b>Phát sinh giảm trong kì</b></td>
                    <td style="text-align: center; border: 1px solid black; white-space: normal; width: 100px" rowspan="2"><b>Trả lại tiền thừa</b></td>
                    <td style="text-align: center; border: 1px solid black; white-space: normal; width: 100px" rowspan="2"><b>Số dư cuối kì</b></td>
                </tr>
                <tr>
                    <td style="text-align: center; border: 1px solid black; white-space: normal; width: 100px"><b>Số dư đầu kì</b></td>
                    <td style="text-align: center; border: 1px solid black; white-space: normal; width: 100px"><b>Phát sinh tăng trong kì</b></td>
                    <td style="text-align: center; border: 1px solid black; white-space: normal; width: 100px"><b>Phát sinh giảm trong kì</b></td>
                    <td style="text-align: center; border: 1px solid black; white-space: normal; width: 100px"><b>Trả lại tiền thừa</b></td>
                    <td style="text-align: center; border: 1px solid black; white-space: normal; width: 100px"><b>Số dư cuối kì</b></td>
                </tr>
                <tr>
                    <td style="border: 1px solid black; font-weight: bold; text-align: center" colspan="4">Tổng cộng</td>
                    <td style="border: 1px solid black; font-weight: bold; text-align: right">' . ($data['dept_begin'] != 0 ? formatCurrency($data['dept_begin']) : '-') . '</td>
                    <td style="border: 1px solid black; font-weight: bold; text-align: right">' . ($data['summary']['total_payable'] != 0 ? formatCurrency($data['summary']['total_payable']) : '-') . '</td>
                    <td style="border: 1px solid black; font-weight: bold; text-align: right">' . ($data['summary']['adjust_has'] != 0 ? formatCurrency($data['summary']['adjust_has']) : '-') . '</td>
                    <td style="border: 1px solid black; font-weight: bold; text-align: right">' . ($data['summary']['total_returned'] != 0 ? formatCurrency($data['summary']['total_returned']) : '-') . '</td>
                    <td style="border: 1px solid black; font-weight: bold; text-align: right">' . ($data['summary']['total_paid'] != 0 ? formatCurrency($data['summary']['total_paid']) : '-') . '</td>
                    <td style="border: 1px solid black; font-weight: bold; text-align: right">' . ($data['summary']['adjust_debt'] != 0 ? formatCurrency($data['summary']['adjust_debt']) : '-') . '</td>
                    <td style="border: 1px solid black; font-weight: bold; text-align: right">' . ($data['summary']['total_debt_1311'] != 0 ? formatCurrency($data['summary']['total_debt_1311']) : '-') . '</td>
                    <td style="border: 1px solid black; font-weight: bold; text-align: right">' . ($data['summary']['amount_left_to_pay'] + $data['dept_begin'] != 0 ? formatCurrency($data['summary']['amount_left_to_pay'] + $data['dept_begin']) : '-') . '</td>
                </tr>
            </thead>
            <tbody>
            ' . $rows . '
            </tbody>
        </table>';

        return $result;
    }

    /**
     * @param $request
     * @param $data
     * @return array
     */
    public static function getDataPrintCompareCustomerDebt($request, $data)
    {
        $result = [];
        if (isset($request['customers'])) {
            $customers = Customer::query()->whereIn('id', $request['customers'])->get()->implode('fullname', ', ');
            $result['KHACH_HANG'] = $customers;
        }
        if (isset($request['companies'])) {
            $companies = Company::query()->whereIn('id', $request['companies'])->get()->implode('name', ',');
            $result['CONG_TY'] = $companies;
        }
        if (isset($request['departments'])) {
            $departments = Department::query()->whereIn('id', $request['departments'])->get()->implode('name', ',');
            $result['PHONG_BAN'] = $departments;
        }
        if (isset($request['parts'])) {
            $parts = Part::query()->whereIn('id', $request['parts'])->get()->implode('name', ',');
            $result['BO_PHAN'] = $parts;
        }
        if (isset($request['employees'])) {
            $employees = Employee::query()->whereIn('id', $request['employees'])->get()->implode('fullname', ',');
            $result['NHAN_VIEN'] = $employees;
        }
        if (isset($request['startDate'])) {
            $result['TU_NGAY'] = Carbon::parse($request['startDate'])->format('d/m/Y');
        }
        if (isset($request['endDate'])) {
            $result['DEN_NGAY'] = Carbon::parse($request['endDate'])->format('d/m/Y');
        }

        $result['HEADER'] = Auth::user()->info->company->header;
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');
        $result['CHI_TIET'] = self::getCompareCustomerDebtsDataTable($data);

        return $result;
    }

    /**
     * @return array
     */
    public static function getDbRaw($start_date, $is_rule_contract = false)
    {
        $raw = [
            DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning','App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Sale\\\LiquidationRecord', 'App\\\Model\\\Customers\\\WrAccountingService') THEN money_value_exchange ELSE 0 END) as total_payable")),
            DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport', 'App\\\Model\\\Warehouse\\\BorrowSell', 'App\\\Model\\\Sale\\\ServiceAccounting', 'App\\\Model\\\Sale\\\LiquidationRecord', 'App\\\Model\\\Customers\\\WrAccountingService') THEN money_value_exchange ELSE 0 END) as total_payable_has")),
            DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept') THEN money_value_exchange ELSE 0 END) as adjust_debt")),
            DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport') THEN money_value_exchange ELSE 0 END) as total_returned")),
            DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport') THEN money_value_exchange ELSE 0 END) as total_returned_debt")),
            DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillIncome', 'App\\\Model\\\Accounting\\\DeclareDebtBeginning', 'App\\\Model\\\IncomeExpenditure\\\BillIncomeReport') THEN money_value_exchange ELSE 0 END) as total_paid")),
            DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept') THEN money_value_exchange ELSE 0 END) as adjust_has")),
            DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN money_value_exchange ELSE 0 END) as total_debt_1311")),
        ];

        return $raw;
    }

    /**
     * @param $request
     * @return array
     */
    public static function getDebtReconciliationReport($request)
    {
        $account_id = 21; // tài khoản 131
        $account_ids = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        $account_ids = array_merge([$account_id], $account_ids);
        $select = ['contractable_id', 'contractable_type', 'contract_type', 'invoiceable_date_accounting', 'created_at'];
        array_push($select, ...self::getDbRaw($request->startDate));
        $query = AccountDetail::query()
            ->select($select)
            ->with([
                'contractable',
                'invoiceable'
            ])
            ->whereIn('customer_id', $request->customers)
            ->whereIn('account_id', $account_ids);

        $query = self::applyCompareCustomerDebtsFilter($query, $request);

        $collections = $query
            ->groupBy('contractable_id', 'contractable_type')
            ->orderBy('contractable_id')
            ->orderBy(DB::raw('DATE(invoiceable_date_accounting)'))
            ->orderBy('created_at')
            ->paginate($request->per_page, '', 'page', $request->current_page);

        $current_page = $request->get('current_page');
        if ($current_page > 1) {
            $first = $collections->first();
            if ($first) {
                $q = AccountDetail::query()
                    ->whereIn('customer_id', $request->customers)
                    ->whereIn('account_id', $account_ids)
                    ->where('contractable_id', '<', $first->contractable_id);
                $q = self::applyCompareCustomerDebtsFilter($q, $request);
                $count = $q->count(DB::raw('DISTINCT contractable_id'));
                $number = $count + 1;
            } else {
                $number = 1;
            }
        } else {
            $number = 1;
        }

        $data = collect([]);
        foreach ($collections as $collection) {
            $collection->total_debt_1311_begin = $collection->sum_debt - $collection->sum_has;
            if (!intval($collection->total_debt_1311_begin)
                && !intval($collection->total_payable) && !intval($collection->total_payable_has) && !intval($collection->adjust_debt)
                && !intval($collection->total_returned) && !intval($collection->total_returned_debt) && !intval($collection->adjust_has)
                && !intval($collection->total_paid) && !intval($collection->total_debt_1311)) {
                continue;
            }

            $contractable = $collection->contractable;
            if (!$contractable) continue;
            $current_contract = self::createCurrentContract($contractable, $collection);
            $current_contract->number_order = $number;

            $rows = self::processCommonContract($current_contract, $number, $collection, $request);

            if (intval($current_contract->total_debt_1311_begin) || ($current_contract->total_payable) || ($current_contract->adjust_has)
                || ($current_contract->total_paid) || $current_contract->total_returned || ($current_contract->adjust_debt)
                || ($current_contract->total_debt_1311) || ($current_contract->amount_left_to_pay)) {
                $current_contract->number_order = $number;
                $rows->prepend($current_contract);
                $data = $data->concat($rows);
                $number += 1;
            }
        }

        return [
            'data' => $data,
            'total' => $collections->total(),
            'current_page' => $request->current_page,
            'summary' => self::getDebtReconciliationReportSummary($request),
            'dept_begin' => AccountDetail::getDeptBegin($request, 21)
        ];
    }

    /**
     * @param $current_contract
     * @param $number
     * @param $collection
     * @param $request
     * @return Collection
     */
    public static function processRuleContract($current_contract, $number,  $collection, $request)
    {
        $account_ids = [21, 22, 23];
        $select = ['invoiceable_id', 'invoiceable_type', 'invoiceable_date_accounting', 'created_at'];
        array_push($select, ...self::getDbRaw($request->startDate, true));
        $collections = AccountDetail::query()
            ->select($select)
            ->where([
                'contractable_type' => $collection->contractable_type,
                'contractable_id' => $collection->contractable_id
            ])
            ->whereIn('invoiceable_type', [ProductExport::class, BorrowSell::class])
            ->whereDate('invoiceable_date_accounting', '<', addDay($request->endDate))
            ->whereIn('account_id', $account_ids)
            ->groupBy('invoiceable_id', 'invoiceable_type')
            ->orderBy(DB::raw('DATE(invoiceable_date_accounting)'))
            ->orderBy('created_at')
            ->havingRaw("sum_debt <> 0 OR sum_has <> 0 OR total_payable <> 0 OR total_payable_has <> 0 OR total_returned <> 0 OR total_returned_debt <> 0 OR total_paid <> 0 OR total_debt_1311 <> 0")
            ->get();

        $index = 1;
        $rows = collect([]);
        $select = ['invoiceable_id', 'invoiceable_type', 'invoiceable_date_accounting'];
        array_push($select, ...self::getDbRaw($request->startDate, false));
        foreach ($collections as $collection) {
            $collection->total_debt_1311_begin = $collection->sum_debt - $collection->sum_has;
            $collection = self::getDetail($collection);
            $collection->total_payable -= $collection->total_payable_has;
            $collection->total_returned -= $collection->total_returned_debt;

            $collection->number_order = "$number.$index";
            $rows->add($collection);

            $collection_ = clone $collection;
            $collection_->total_returned = 0;
            $collection_->total_paid = 0;
            $collection_->total_debt_1311 = 0;
            $collection_->amount_left_to_pay = $collection_->total_payable + $collection_->total_debt_1311_begin;
            $collection_->number_order = "$number.$index.1";
            $rows->add($collection_);

            $collection->customClass = true;
            $bills = $collection->invoiceable->bills()
                ->select($select)
                ->with([
                    'invoiceable',
                ])
                ->whereIn('account_id', $account_ids)
                ->whereDate('invoiceable_date_accounting', '>=', $request->startDate)
                ->whereDate('invoiceable_date_accounting', '<', addDay($request->endDate))
                ->groupBy(['invoiceable_id', 'invoiceable_type'])
                ->orderBy(DB::raw('DATE(invoiceable_date_accounting)'))
                ->orderBy('created_at')
                ->get();

            $amount_left_to_pay = $collection->total_debt_1311_begin + $collection->total_payable;
            foreach ($bills as $k => $bill) {

                $bill = self::getDetail($bill);
                $k += 2;

                $bill->number_order = "$number.$index.$k";
                $bill->total_payable -= $bill->total_payable_has;
                $bill->total_returned -= $bill->total_returned_debt;

                $amount_left_to_pay_detail = $bill->total_debt_1311_begin + $bill->total_payable - $bill->total_returned - $bill->total_paid + $bill->total_debt_1311;
                $amount_left_to_pay += $amount_left_to_pay_detail;
                $bill->amount_left_to_pay = $amount_left_to_pay;

                $collection->total_payable += $bill->total_payable;
                $collection->total_paid += $bill->total_paid;
                $collection->total_returned += ($bill->total_returned ?: 0);
                $collection->total_debt_1311 += ($bill->total_debt_1311 ?: 0);

            }
            $collection->amount_left_to_pay= $collection->total_debt_1311_begin + $collection->total_payable - $collection->total_returned - $collection->total_paid + $collection->total_debt_1311;
            $rows = $rows->concat($bills);

            $index += 1;
        }
        return $rows;
    }

    /**
     * @param $current_contract
     * @param $number
     * @param $collection
     * @param $request
     * @return Collection
     */
    public static function processCommonContract($current_contract, $number, $collection, $request)
    {
        $account_ids = [21, 22, 23];
        $select = ['invoiceable_id', 'invoiceable_type', 'invoiceable_date_accounting'];
        array_push($select, ...self::getDbRaw($request->startDate));
        $collections = AccountDetail::query()
            ->select($select)
            ->with('invoiceable')
            ->where([
                'contractable_type' => $collection->contractable_type,
                'contractable_id' => $collection->contractable_id,
            ])
            ->whereIn('account_id', $account_ids)
            ->whereDate('invoiceable_date_accounting', '>=', $request->startDate)
            ->whereDate('invoiceable_date_accounting', '<', addDay($request->endDate))
            ->groupBy(['invoiceable_id', 'invoiceable_type'])
            ->orderBy(DB::raw('DATE(invoiceable_date_accounting)'))
            ->orderBy('created_at')
            ->havingRaw("total_payable <> 0 OR total_payable_has <> 0 OR adjust_debt <> 0 OR total_returned <> 0 OR total_returned_debt <> 0 OR total_paid <> 0 OR adjust_has <> 0 OR total_debt_1311 <> 0")
            ->get();

        $amount_left_to_pay = $current_contract->total_debt_1311_begin;
        $index = 1;
        $rows = collect([]);
        foreach ($collections as $collection) {
            $collection = self::getDetail($collection);
            $collection->total_payable -= $collection->total_payable_has;
            $collection->total_returned -= $collection->total_returned_debt;
            $amount_left_to_pay_detail = $collection->total_payable - $collection->total_returned - $collection->total_paid + $collection->total_debt_1311;
            $amount_left_to_pay += $amount_left_to_pay_detail;
            $collection->amount_left_to_pay = $amount_left_to_pay;

            $collection->number_order = "$number.$index";
            $rows->add($collection);
            $index += 1;
        }
        return $rows;
    }

    /**
     * @param $contractable
     * @param $data
     * @return stdClass
     */
    public static function createCurrentContract($contractable, $data)
    {
        $contractable->append('link');
        $current_contract = new stdClass();
        $current_contract->id = $contractable->id;
        $current_contract->code = $contractable->code;
        $current_contract->link = $contractable->link;
        $current_contract->total_debt_1311_begin = $data->total_debt_1311_begin;
        $current_contract->total_payable = $data->total_payable - $data->total_payable_has;
        $current_contract->adjust_debt = $data->adjust_debt;
        $current_contract->total_paid = $data->total_paid;
        $current_contract->total_returned = $data->total_returned - $data->total_returned_debt;
        $current_contract->adjust_has = $data->adjust_has;
        $current_contract->total_debt_1311 = $data->total_debt_1311;
        $current_contract->amount_left_to_pay = $current_contract->total_debt_1311_begin + $current_contract->total_payable + $current_contract->adjust_debt - $current_contract->total_returned - $current_contract->adjust_debt - $current_contract->total_paid + $current_contract->total_debt_1311;
        return $current_contract;
    }

    /**
     * @param $request
     * @return \Illuminate\Database\Eloquent\Builder|Model|Builder|object|null
     */
    public static function getDebtReconciliationReportSummary($request)
    {
        $account_id = 21; // tài khoản 131
        $account_ids = Account::query()->where('identify_number_parent', 131)->pluck('id')->toArray();
        $account_ids = array_merge([$account_id], $account_ids);
        $query = AccountDetail::query()
            ->select(self::getDbRaw($request->startDate))
            ->whereIn('customer_id', $request->customers)
            ->whereIn('account_id', $account_ids);

        $query = self::applyCompareCustomerDebtsFilter($query, $request);
        $rsl = $query->first();
        $rsl->total_payable -= $rsl->total_payable_has;
        $rsl->adjust_debt = $rsl->adjust_debt;
        $rsl->total_returned -= $rsl->total_returned_debt;
        $rsl->adjust_has = $rsl->adjust_has;
        $rsl->amount_left_to_pay = $rsl->total_payable + $rsl->adjust_debt - $rsl->total_returned - $rsl->adjust_has - $rsl->total_paid + $rsl->total_debt_1311;
        return $rsl;
    }

    /**
     * @param $object
     * @return mixed
     */
    public static function getDetail($object)
    {
        if ($object->invoiceable_type === DeclareDebtBeginning::class) {
            $object->detail_link = route('declareDebtBeginning.index',
                ['contract_id' => $object->invoiceable_id]);
        } elseif ($object->invoiceable_type === ServiceAccounting::class) {
            $object->detail_link = route('serviceAccounting.show', $object->invoiceable_id);
        } elseif ($object->invoiceable_type === WrAccountingService::class) {
            $object->detail_link = route('WrAccountingService.show', $object->invoiceable_id);
        } elseif ($object->invoiceable_type === LiquidationRecord::class) {
            $object->detail_link = route('liquidationRecord.show', $object->invoiceable_id);
        } elseif ($object->invoiceable_type === BillIncomeReport::class) {
            $object->detail_link = route('bill_income_report.show', $object->invoiceable_id);
        } elseif ($object->invoiceable_type === BillIncome::class) {
            $object->detail_link = route('bill_income.show', $object->invoiceable_id);
        } elseif ($object->invoiceable_type === ProductExport::class) {
            $object->product_export_request_code = $object->invoiceable->product_export_request->code;
        } elseif ($object->invoiceable_type === BorrowSell::class) {
            $object->borrow_sell_request_code = $object->invoiceable->parent->code;
        } elseif ($object->invoiceable_type === ProductImport::class) {
            $object->product_import_request_code = $object->invoiceable->warehouse_import->warehouse_import_request->product_import_request->code ?? '';
            $object->detail_link = route('productImport.show', $object->invoiceable_id);
            if (!$object->product_import_request_code) {
                $product_import_request_id = $object->invoiceable->product_import_request_id;
                if ($product_import_request_id) {
                    $product_import_request = ProductImportRequest::where('id', $product_import_request_id)->first();
                    if ($product_import_request) {
                        $object->product_import_request_code = $product_import_request->code;
                        $object->product_import_request_link = route('productImportRequest.show', $product_import_request->id);
                    }
                }
            }
        } elseif ($object->invoiceable_type === DeclareDebtSupplierBeginning::class) {
            $object->detail_link = route('declareDebtSupplierBeginning.show', $object->invoiceable_id);
        } elseif ($object->invoiceable_type === OrderImportRequest::class){
            $object->detail_link = route('orderImportRequest.show', $object->invoiceable_id);
        } elseif ($object->invoiceable_type === BillPayment::class){
            $object->bill_payment_request_code = $object->invoiceable->bill_payment_request ? '<a href="' . route('bill_payment_request.show', $object->invoiceable->bill_payment_request->id) . '" title="Xem" target="_blank">' . $object->invoiceable->bill_payment_request->code . '</a>' : '';
            $object->detail_link = route('bill_payment.show', $object->invoiceable_id);
        } elseif ($object->invoiceable_type === BillPaymentAuthorization::class){
            $object->bill_payment_authorization_request_code = $object->invoiceable->bill_payment_request ? '<a href="' . route('bill_payment_request.show', $object->invoiceable->bill_payment_request->id) . '" title="Xem" target="_blank">' . $object->invoiceable->bill_payment_request->code . '</a>' : '';
            $object->detail_link = route('bill_payment_authorization.show', $object->invoiceable_id);
        } elseif ($object->invoiceable_type === BillAdjustDept::class) {
            $object->bill_adjust_dept_request_code = $object->invoiceable->bill_adjust_dept_request ? '<a href="' . route('bill_adjust_dept_request.show', $object->invoiceable->bill_adjust_dept_request->id) . '" title="Xem" target="_blank">' . $object->invoiceable->bill_adjust_dept_request->code . '</a>' : '';
            $object->detail_link = route('bill_adjust_dept.show', $object->invoiceable_id);
        } else {
            $object->detail_link = route('bill_adjust_dept.show', $object->invoiceable_id);
        }
        $object->date = $object->invoiceable_date_accounting ? $object->invoiceable_date_accounting->format('d/m/Y') : '';
        $object->note = self::getInvoiceableNote($object);
        return $object;
    }

    /**
     * @param $object
     * @return mixed|string
     */
    public static function getInvoiceableNote($object)
    {
        $invoiceable_type = $object->invoiceable_type;
        $invoiceable = $object->invoiceable;
        if ($invoiceable_type == BillAdjustDept::class) {
            $detail = $invoiceable->details()
                ->where('contract_id', $object->contractable_id)
                ->first();
            return $detail ? $detail->note : '';
        } elseif ($invoiceable_type == BillIncome::class) {
            $detail = $invoiceable->details()
                ->where('objectable_id', $object->contractable_id)
                ->where('objectable_type', Contract::class)
                ->first();
            return $detail ? $detail->note : '';
        } elseif ($invoiceable_type == BillPayment::class || $invoiceable_type == BillPaymentAuthorization::class) {
            $detail = $invoiceable->details()
                ->where('contractable_id', $object->contractable_id)
                ->where('contractable_type', Contract::class)
                ->first();
            return $detail ? $detail->note : '';
        } else {
            return $invoiceable->note ?? '';
        }
    }

    /**
     * @param $query
     * @param Request $request
     * @return mixed
     */
    public static function applyCompareCustomerDebtsFilter($query, $request)
    {
        if (!empty($request->companies) || !empty($request->departments) || !empty($request->parts) || !empty($request->employees)) {
            $query->whereHasMorph('contractable', [FirmContract::class, WrServiceContract::class], function ($q) use ($request) {
                if (!empty($request->companies) || !empty($request->departments) || !empty($request->parts)) {
                    $q->whereHas('employee_create.info', function ($query) use ($request) {

                        if (!empty($request->companies)) {
                            $query->whereIn('company_id', $request->companies);
                        }

                        if (!empty($request->departments)) {
                            $query->whereIn('department_id', $request->departments);
                        }

                        if (!empty($request->parts) && !in_array('not_in_part', $request->parts)) {
                            $query->whereIn('part_id', $request->parts);
                        }

                        return $query;
                    });
                }
                if (!empty($request->employees)) {
                    $q->whereIn('created_by', $request->employees);
                }

            });
        }

        if (!empty($request->contract_code)) {
            $query->where('contractable_code', 'LIKE', '%' . $request->contract_code . '%');
        }

//        if (!empty($request->startDate)) {
//            $query->whereDate('invoiceable_date_accounting', '>=', $request->startDate);
//        }

        if (!empty($request->endDate)) {
            $query->whereDate('invoiceable_date_accounting', '<', addDay($request->endDate));
        }

        return $query;
    }

    /**
     * @param $corporationPermission
     * @param $companyPermission
     * @param $departmentPermission
     * @param $partPermission
     * @return array|bool[]|false
     */
    public static function getSelectionCanShow($corporationPermission, $companyPermission, $departmentPermission, $partPermission)
    {
        $user = Auth::user();
        if ($user->can($corporationPermission)) {
            return [
                'company' => true,
                'department' => true,
                'part' => true,
                'employee' => true
            ];
        } elseif ($user->can($companyPermission)) {
            return [
                'company' => false,
                'department' => true,
                'part' => true,
                'employee' => true
            ];
        } elseif ($user->can($departmentPermission)) {
            return [
                'company' => false,
                'department' => false,
                'part' => true,
                'employee' => true
            ];
        } elseif ($user->can($partPermission)) {
            return [
                'company' => false,
                'department' => true,
                'part' => true,
                'employee' => true
            ];
        } else {
            return false;
        }
    }

    /**
     * @return array
     */
    public static function getDbSupplierRaw($start_date, $is_rule_contract = false)
    {
        $raw = [
            // hàng hóa chi phí
            DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport', 'App\\\Model\\\Warehouse\\\OrderImportRequest') THEN money_value_exchange ELSE 0 END) as total_payable")),
            // điều chỉnh công nợ phát sinh có
            DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value_exchange ELSE 0 END) as adjust_debt_has")),
            // xuất trả lại
            DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport') THEN money_value_exchange ELSE 0 END) as total_returned_debt")),
            // đã thanh toán
            DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN money_value_exchange ELSE 0 END) as total_paid")),
            // ĐIều chỉnh công nợ phát sinh nợ
            DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value_exchange ELSE 0 END) as adjust_debt")),
            DB::raw("(CASE
                WHEN contractable_type = 'App\\\Model\\\Order\\\BuyContract2' THEN 'buy_contract_2'
                WHEN contractable_type = 'App\\\Model\\\Order\\\InlandBuyContract' THEN 'inland_buy_contract'
                WHEN contractable_type = 'App\\\Model\\\Order\\\InlandBuyContractNew' THEN 'inland_buy_contract_new'
                WHEN contractable_type = 'App\\\Model\\\Order\\\FirmWarrantyConfirm' THEN 'firm_warranty_confirm'
                ELSE 'inventory_discrepancy_hadling_import' END) as contract_type")
        ];

        return $raw;
    }

     /**
     * @return array
     */
    public static function getDbSupplierNationRaw($start_date, $is_rule_contract = false)
    {
        $raw = [
            // hàng hóa chi phí
            DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport', 'App\\\Model\\\Warehouse\\\OrderImportRequest') THEN money_value ELSE 0 END) as total_payable")),
            // điều chỉnh công nợ phát sinh có
            DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value ELSE 0 END) as adjust_debt_has")),
            // xuất trả lại
            DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport') THEN money_value ELSE 0 END) as total_returned_debt")),
            // đã thanh toán
            DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN money_value ELSE 0 END) as total_paid")),
            // ĐIều chỉnh công nợ phát sinh nợ
            DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value ELSE 0 END) as adjust_debt")),
            DB::raw("(CASE
                WHEN contractable_type = 'App\\\Model\\\Order\\\BuyContract2' THEN 'buy_contract_2'
                WHEN contractable_type = 'App\\\Model\\\Order\\\InlandBuyContract' THEN 'inland_buy_contract'
                WHEN contractable_type = 'App\\\Model\\\Order\\\InlandBuyContractNew' THEN 'inland_buy_contract_new'
                WHEN contractable_type = 'App\\\Model\\\Order\\\FirmWarrantyConfirm' THEN 'firm_warranty_confirm'
                ELSE 'inventory_discrepancy_hadling_import' END) as contract_type")
        ];

        return $raw;
    }

    /**
     * @param Request $request
     * @return array
     */
    public static function compareSupplierDebtDetailsData($request, $get_all = false)
    {
        // Get bảng đối chiếu NCC trong nước
        $datas = self::getSupplierDatas($request);
        // Get HĐ theo NCC
        $contracts = self::getSupplierContractDatas($request);
        $datas = $datas->map(function ($supplier) use ($contracts, $request) {
            $contractCo = $contracts
                ->where('supplier_id', $supplier['supplier_id'])
                ->values();
            $supplier['contracts'] = $contractCo;
            $supplier['contracts']->map(function ($contract) use ($request) {
                $rowData = self::processSupplierCommonContract($contract, $request);
                $contract['invoiceable'] = $rowData;
                return $contract;
            });
            return $supplier;
        });

        return $datas;
    }

    public static function getSupplierDatas($request) {
        $datas = collect();
        $start_date = (new Carbon($request->startDate))->format('Y-m-d');
        $query = AccountDetail::query()
            ->select([
                'supplier_id',
                // hàng hóa chi phí
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport', 'App\\\Model\\\Warehouse\\\OrderImportRequest') THEN money_value_exchange ELSE 0 END) as total_payable")),
                // điều chỉnh công nợ phát sinh có
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value_exchange ELSE 0 END) as adjust_debt_has")),
                // xuất trả lại
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport') THEN money_value_exchange ELSE 0 END) as total_returned_debt")),
                // đã thanh toán
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN money_value_exchange ELSE 0 END) as total_paid")),
                // ĐIều chỉnh công nợ phát sinh nợ
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value_exchange ELSE 0 END) as adjust_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) < ':start_date' THEN money_value_exchange ELSE 0 END) as sum_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) < ':start_date' THEN money_value_exchange ELSE 0 END) as sum_has")),
                DB::raw("(CASE
                    WHEN contractable_type = 'App\\\Model\\\Order\\\BuyContract2' THEN 'buy_contract_2'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\InlandBuyContract' THEN 'inland_buy_contract'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\InlandBuyContractNew' THEN 'inland_buy_contract_new'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\FirmWarrantyConfirm' THEN 'firm_warranty_confirm'
                    WHEN contractable_type = 'App\\Model\\Contract\\BuyDebtContractBeginning' THEN 'buy_debt_contract_beginning'
                    ELSE 'inventory_discrepancy_hadling_import' END) as contract_type")
            ])
            ->with([
                'supplier' => function ($q) {
                    $q->select(['id', 'fullname', 'code']);
                }
            ])
            ->whereHas('supplier', function($q) {
                $q->where('customer_type', '!=', 3);
            })
            ->whereIn('contractable_type', [BuyContract2::class, InlandBuyContract::class, InlandBuyContractNew::class, FirmWarrantyConfirm::class, InventoryDiscrepancyHandlingImport::class, BuyDebtContractBeginning::class])
            ->whereNotNull('supplier_id')
            ->where('money_value_exchange', '>', 0)
            ->where('account_id', 99);

        $query = self::permissionsFilterDataSupplier($query, $request);
        $query = $query->groupBy('supplier_id');
        $collections = $query
            ->havingRaw('sum_has - sum_debt + total_payable + adjust_debt_has + total_returned_debt + total_paid + adjust_debt <> 0')
            ->orderBy('supplier_id');
        $collections = $collections->get()->toArray();

        foreach ($collections as $item) {
            $item['total_debt_1311_begin'] =  $item['sum_has'] - $item['sum_debt'];
            $item['total_adjust_debt_has'] =  $item['adjust_debt_has'] + $item['total_payable'];
            $item['total_return'] =  $item['total_returned_debt'] + $item['adjust_debt'] + $item['total_paid'];
            $item['amount_left_to_pay'] =  $item['total_debt_1311_begin'] + $item['total_adjust_debt_has'] - $item['total_return'];
            $datas->push(collect($item));
        }
        return $datas;
    }

    public static function getSupplierContractDatas($request) {
        $datas = collect();
        $start_date = (new Carbon($request->startDate))->format('Y-m-d');
        $query = AccountDetail::query()
            ->select([
                'supplier_id',
                'contractable_id',
                'contractable_type',
                'contract_type',
                'invoiceable_date_accounting',
                'created_at',
                'supplier_id',
                'invoiceable_id',
                // hàng hóa chi phí
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport', 'App\\\Model\\\Warehouse\\\OrderImportRequest') THEN money_value_exchange ELSE 0 END) as total_payable")),
                // điều chỉnh công nợ phát sinh có
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value_exchange ELSE 0 END) as adjust_debt_has")),
                // xuất trả lại
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport') THEN money_value_exchange ELSE 0 END) as total_returned_debt")),
                // đã thanh toán
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN money_value_exchange ELSE 0 END) as total_paid")),
                // ĐIều chỉnh công nợ phát sinh nợ
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value_exchange ELSE 0 END) as adjust_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) < ':start_date' THEN money_value_exchange ELSE 0 END) as sum_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) < ':start_date' THEN money_value_exchange ELSE 0 END) as sum_has")),
                DB::raw("(CASE
                    WHEN contractable_type = 'App\\\Model\\\Order\\\BuyContract2' THEN 'buy_contract_2'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\InlandBuyContract' THEN 'inland_buy_contract'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\InlandBuyContractNew' THEN 'inland_buy_contract_new'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\FirmWarrantyConfirm' THEN 'firm_warranty_confirm'
                    WHEN contractable_type = 'App\\Model\\Contract\\BuyDebtContractBeginning' THEN 'buy_debt_contract_beginning'
                    ELSE 'inventory_discrepancy_hadling_import' END) as contract_type")
            ])
            ->with([
                'supplier' => function ($q) {
                    $q->select(['id', 'fullname', 'code']);
                },
                'contractable.employee_create.info.part',
                'contractable.employee_create.info.department',
            ])
            ->whereHas('supplier', function($q) {
                $q->where('customer_type', '!=', 3);
            })
            ->whereIn('contractable_type', [BuyContract2::class, InlandBuyContract::class, InlandBuyContractNew::class, FirmWarrantyConfirm::class, InventoryDiscrepancyHandlingImport::class, BuyDebtContractBeginning::class])
            ->whereNotNull('supplier_id')
            ->where('money_value_exchange', '>', 0)
            ->where('account_id', 99);

        $query = self::permissionsFilterDataSupplier($query, $request);
        $query = $query->groupBy('supplier_id', 'contractable_id', 'contractable_type');
        $collections = $query
            ->havingRaw('sum_has - sum_debt + total_payable + adjust_debt_has + total_returned_debt + total_paid + adjust_debt <> 0')
            ->orderBy('contractable_id')
            ->orderBy(DB::raw('DATE(invoiceable_date_accounting)'))
            ->orderBy('created_at');
        $collections = $collections->get()->toArray();

        foreach ($collections as $item) {
             // lây thông tin hợp đồng
             if ($item['contractable']) {
                if ($item['contract_type'] == 'buy_contract_2') {
                    $link = '<a target="_blank" href="' . route('buyContract2.show', $item['contractable']['id']) . '">' .  $item['contractable']['code'] . '</a>';
                } else if ($item['contract_type'] == 'inland_buy_contract') {
                    $link = '<a target="_blank" href="' . route('inlandBuyContract.show', $item['contractable']['id']) . '">' .  $item['contractable']['code'] . '</a>';
                } else if ($item['contract_type'] == 'inland_buy_contract_new') {
                    $link = '<a target="_blank" href="' . route('inlandBuyContractNew.show', $item['contractable']['id']) . '">' . $item['contractable']['code'] . '</a>';
                } else if ($item['contract_type'] == 'firm_warranty_confirm') {
                    $link = '<a target="_blank" href="' . route('firmWarrantyConfirm.show', $item['contractable']['id']) . '">' . $item['contractable']['code'] . '</a>';
                } else if ($item['contract_type'] == 'buy_debt_contract_beginning') {
                    $link = '<a target="_blank" href="' . route('buyDebtBeginning.show', $item['contractable']['id']) . '">' . $item['contractable']['code'] . '</a>';
                } else {
                    $link = '<a target="_blank" href="' . route('inventory.discrepancy.show', $item['contractable']['id']) . '">' . $item['contractable']['code'] . '</a>';
                }
                $item['contractable']['link'] = $link;
            }

            $item['total_debt_1311_begin'] =  $item['sum_has'] - $item['sum_debt'];
            $item['total_adjust_debt_has'] =  $item['adjust_debt_has'] + $item['total_payable'];
            $item['total_return'] =  $item['total_returned_debt'] + $item['adjust_debt'] + $item['total_paid'];
            $item['amount_left_to_pay'] =  $item['total_debt_1311_begin'] + $item['total_adjust_debt_has'] - $item['total_return'];
            $datas->push(collect($item));
        }
        return $datas;
    }

    /**
     * @param Request $request
     * @return array
     */
    public static function getCompareReportSupplierNationData($request, $get_all = false)
    {
        if (!empty($request->input('current_page'))) {
            $page = $request->input('current_page');
        } else {
            $page = "1";
        }
        $perPage = 15;
        $offset = ($page - 1) * $perPage;
        $account_ids = [99];

        $start_date = (new Carbon($request->startDate))->format('Y-m-d');
        // Get NCC
        $datas = self::getSupplierNationDatas($request, $start_date);
        // Get HĐ theo NCC
        $contracts = self::getSupplierContractNationDatas($request, $start_date);
        $datas = $datas->map(function ($supplier) use ($contracts, $request) {
            $contractCo = $contracts
                ->where('supplier_id', $supplier['supplier_id'])
                ->values();
            $amount_left_to_exchange = $contractCo->sum('amount_left_to_exchange');
            $supplier['amount_left_to_exchange'] = $amount_left_to_exchange;
            $supplier['contracts'] = $contractCo;
            $supplier['contracts']->map(function ($contract) use ($request) {
                $rowData = self::processCompareSupplierCommonContract($contract, $request);
                $contract['invoiceable'] = $rowData;
                return $contract;
            });
            return $supplier;
        });

        return $datas;
    }

    public static function getSupplierNationDatas($request, $start_date) {
        $datas = collect();
        $query = AccountDetail::query()
            ->select([
                'supplier_id',
                // hàng hóa chi phí
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport', 'App\\\Model\\\Warehouse\\\OrderImportRequest') THEN money_value ELSE 0 END) as total_payable")),
                // điều chỉnh công nợ phát sinh có
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value ELSE 0 END) as adjust_debt_has")),
                // xuất trả lại
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport') THEN money_value ELSE 0 END) as total_returned_debt")),
                // đã thanh toán
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN money_value ELSE 0 END) as total_paid")),
                // ĐIều chỉnh công nợ phát sinh nợ
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value ELSE 0 END) as adjust_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) < ':start_date' THEN money_value ELSE 0 END) as sum_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) < ':start_date' THEN money_value ELSE 0 END) as sum_has")),
                DB::raw("(CASE
                    WHEN contractable_type = 'App\\\Model\\\Order\\\BuyContract2' THEN 'buy_contract_2'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\InlandBuyContract' THEN 'inland_buy_contract'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\InlandBuyContractNew' THEN 'inland_buy_contract_new'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\FirmWarrantyConfirm' THEN 'firm_warranty_confirm'
                    WHEN contractable_type = 'App\\Model\\Contract\\BuyDebtContractBeginning' THEN 'buy_debt_contract_beginning'
                    ELSE 'inventory_discrepancy_hadling_import' END) as contract_type")
            ])
            ->with([
                'supplier' => function ($q) {
                    $q->select(['id', 'fullname', 'code']);
                },
                'contractable.employee_create.info.part',
                'contractable.employee_create.info.department',
                'currency',
            ])
            ->whereHas('supplier', function($q) {
                $q->where('customer_type', '=', 3);
            })
            ->whereIn('contractable_type', [BuyContract2::class, InlandBuyContract::class, InlandBuyContractNew::class, FirmWarrantyConfirm::class, InventoryDiscrepancyHandlingImport::class, BuyDebtContractBeginning::class])
            ->whereNotNull('supplier_id')
            ->where('money_value', '>', 0)
            ->where('account_id', 99);

        $query = self::permissionsFilterDataSupplierNation($query, $request);
        $query = $query->groupBy('supplier_id');
        $collections = $query
            ->havingRaw('sum_has - sum_debt + total_payable + adjust_debt_has + total_returned_debt + total_paid + adjust_debt <> 0')
            ->orderBy('supplier_id');
        $collections = $collections->get()->toArray();

        foreach ($collections as $item) {
            $item['total_debt_1311_begin'] =  $item['sum_has'] - $item['sum_debt'];
            $item['total_adjust_debt_has'] =  $item['adjust_debt_has'] + $item['total_payable'];
            $item['total_return'] =  $item['total_returned_debt'] + $item['adjust_debt'] + $item['total_paid'];
            $item['amount_left_to_pay'] =  $item['total_debt_1311_begin'] + $item['total_adjust_debt_has'] - $item['total_return'];
            $item['amount_left_to_exchange'] = 0;
            $datas->push(collect($item));
        }
        return $datas;
    }

    public static function getSupplierContractNationDatas($request, $start_date) {
        $datas = collect();
        $query = AccountDetail::query()
            ->select([
                'supplier_id',
                'contractable_id',
                'contractable_type',
                'currency_id',
                'exchange_rate',
                // hàng hóa chi phí
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductImport', 'App\\\Model\\\Warehouse\\\OrderImportRequest') THEN money_value ELSE 0 END) as total_payable")),
                // điều chỉnh công nợ phát sinh có
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value ELSE 0 END) as adjust_debt_has")),
                // xuất trả lại
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\Warehouse\\\ProductExport') THEN money_value ELSE 0 END) as total_returned_debt")),
                // đã thanh toán
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillPayment', 'App\\\Model\\\IncomeExpenditure\\\BillPaymentAuthorization') THEN money_value ELSE 0 END) as total_paid")),
                // ĐIều chỉnh công nợ phát sinh nợ
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) >= ':start_date' AND invoiceable_type IN ('App\\\Model\\\IncomeExpenditure\\\BillAdjustDept', 'App\\\Model\\\Accounting\\\DeclareDebtSupplierBeginning') THEN money_value ELSE 0 END) as adjust_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 1 AND date(`invoiceable_date_accounting`) < ':start_date' THEN money_value ELSE 0 END) as sum_debt")),
                DB::raw(str_replace(":start_date", $start_date,"SUM(CASE WHEN type = 2 AND date(`invoiceable_date_accounting`) < ':start_date' THEN money_value ELSE 0 END) as sum_has")),
                DB::raw("(CASE
                    WHEN contractable_type = 'App\\\Model\\\Order\\\BuyContract2' THEN 'buy_contract_2'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\InlandBuyContract' THEN 'inland_buy_contract'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\InlandBuyContractNew' THEN 'inland_buy_contract_new'
                    WHEN contractable_type = 'App\\\Model\\\Order\\\FirmWarrantyConfirm' THEN 'firm_warranty_confirm'
                    WHEN contractable_type = 'App\\Model\\Contract\\BuyDebtContractBeginning' THEN 'buy_debt_contract_beginning'
                    ELSE 'inventory_discrepancy_hadling_import' END) as contract_type")
            ])
            ->with([
                'supplier' => function ($q) {
                    $q->select(['id', 'fullname', 'code']);
                },
                'contractable.employee_create.info.part',
                'contractable.employee_create.info.department',
                'currency',
            ])
            ->whereHas('supplier', function($q) {
                $q->where('customer_type', '=', 3);
            })
            ->whereIn('contractable_type', [BuyContract2::class, InlandBuyContract::class, InlandBuyContractNew::class, FirmWarrantyConfirm::class, InventoryDiscrepancyHandlingImport::class, BuyDebtContractBeginning::class])
            ->whereNotNull('supplier_id')
            ->where('money_value', '>', 0)
            ->where('account_id', 99);

        $query = self::permissionsFilterDataSupplierNation($query, $request);
        $query->groupBy('supplier_id', 'contractable_id', 'contractable_type');

        $collections = $query
            ->havingRaw('sum_has - sum_debt + total_payable + adjust_debt_has + total_returned_debt + total_paid + adjust_debt <> 0')
            ->orderBy('contractable_id')
            ->orderBy(DB::raw('DATE(invoiceable_date_accounting)'))
            ->orderBy('created_at');

        $collections = $collections->get();

        foreach ($collections as $item) {
            // lây thông tin hợp đồng
            if ($item['contractable']) {
                if ($item['contract_type'] == 'buy_contract_2') {
                    $link = '<a target="_blank" href="' . route('buyContract2.show', $item['contractable']['id']) . '">' .  $item['contractable']['code'] . '</a>';
                } else if ($item['contract_type'] == 'inland_buy_contract') {
                    $link = '<a target="_blank" href="' . route('inlandBuyContract.show', $item['contractable']['id']) . '">' .  $item['contractable']['code'] . '</a>';
                } else if ($item['contract_type'] == 'inland_buy_contract_new') {
                    $link = '<a target="_blank" href="' . route('inlandBuyContractNew.show', $item['contractable']['id']) . '">' . $item['contractable']['code'] . '</a>';
                } else if ($item['contract_type'] == 'firm_warranty_confirm') {
                    $link = '<a target="_blank" href="' . route('firmWarrantyConfirm.show', $item['contractable']['id']) . '">' . $item['contractable']['code'] . '</a>';
                } else if ($item['contract_type'] == 'buy_debt_contract_beginning') {
                    $link = '<a target="_blank" href="' . route('buyDebtBeginning.show', $item['contractable']['id']) . '">' . $item['contractable']['code'] . '</a>';
                } else {
                    $link = '<a target="_blank" href="' . route('inventory.discrepancy.show', $item['contractable']['id']) . '">' . $item['contractable']['code'] . '</a>';
                }
                $item['contractable']['link'] = $link;
            }

            $item['total_debt_1311_begin'] =  $item['sum_has'] - $item['sum_debt'];
            $item['total_adjust_debt_has'] =  $item['adjust_debt_has'] + $item['total_payable'];
            $item['total_return'] =  $item['total_returned_debt'] + $item['adjust_debt'] + $item['total_paid'];
            $item['amount_left_to_pay'] =  $item['total_debt_1311_begin'] + $item['total_adjust_debt_has'] - $item['total_return'];
            $item['amount_left_to_exchange'] = $item['amount_left_to_pay'] * $item['exchange_rate'];
            $datas->push(collect($item));
        }
        return $datas;
    }

    /**
     * @param $builder
     * @return array|string|string[]|null
     */
    public static function getSql($builder)
    {
        $sql = $builder->toSql();

        foreach($builder->getBindings() as $binding) {
            $value = is_numeric($binding) ? $binding : "'" . $binding . "'";
            $sql = preg_replace('/\?/', $value, $sql, 1);
        }

        return $sql;
    }

     /**
     * @param $current_contract
     * @param $number
     * @param $collection
     * @param $request
     * @return Collection
     */
    public static function processSupplierCommonContract($collection, $request)
    {
        $account_ids = [99];
        $select = ['id', 'invoiceable_id', 'invoiceable_type','invoiceable_code', 'invoiceable_date_accounting'];
        array_push($select, ...self::getDbSupplierRaw($request->startDate));
        $collections = AccountDetail::query()
            ->select($select)
            ->with('invoiceable')
            ->where([
                'contractable_type' => $collection['contractable_type'],
                'contractable_id' => $collection['contractable_id'],
                'supplier_id' => $collection['supplier_id'],
            ])
            ->whereIn('account_id', $account_ids)
            // ->whereDate('invoiceable_date_accounting', '>=', $request->startDate)
            ->whereDate('invoiceable_date_accounting', '<', addDay($request->endDate))
            ->groupBy(['invoiceable_id', 'invoiceable_type'])
            ->orderBy(DB::raw('DATE(invoiceable_date_accounting)'))
            ->orderBy('created_at')
            ->havingRaw("total_payable + adjust_debt_has + total_returned_debt + total_paid + adjust_debt <> 0")
            ->get();
        $rows = collect([]);
        foreach ($collections as $collection) {
            $collection = self::getDetail($collection);
            $collection->total_debt_1311_begin = $collection->sum_has - $collection->sum_debt;
            $collection->total_adjust_debt_has = $collection->adjust_debt_has + $collection->total_payable;
            $collection->total_return = $collection->total_returned_debt + $collection->adjust_debt + $collection->total_paid;
            $collection->amount_left_to_pay = $collection->total_debt_1311_begin + $collection->total_payable + $collection->adjust_debt_has - $collection->total_returned_debt - $collection->total_paid - $collection->adjust_debt;
            $rows->add($collection);
        }
        return $rows;
    }

    /**
     * @param $current_contract
     * @param $number
     * @param $collection
     * @param $request
     * @return Collection
     */
    public static function processCompareSupplierCommonContract($collection, $request)
    {
        $account_ids = [99];
        $select = ['invoiceable_id', 'invoiceable_type', 'invoiceable_date_accounting', 'currency_id', 'exchange_rate'];
        array_push($select, ...self::getDbSupplierNationRaw($request->startDate));
        $collections = AccountDetail::query()
            ->select($select)
            ->with([
                'invoiceable',
                'currency',
            ])
            ->where([
                'contractable_type' => $collection['contractable_type'],
                'contractable_id' => $collection['contractable_id'],
                'supplier_id' => $collection['supplier_id'],
            ])
            ->whereIn('account_id', $account_ids)
            // ->whereDate('invoiceable_date_accounting', '>=', $request->startDate)
            ->whereDate('invoiceable_date_accounting', '<', addDay($request->endDate))
            ->groupBy(['invoiceable_id', 'invoiceable_type'])
            ->orderBy(DB::raw('DATE(invoiceable_date_accounting)'))
            ->orderBy('created_at')
            ->havingRaw("total_payable + adjust_debt_has + total_returned_debt + total_paid + adjust_debt <> 0")
            ->get();
        $rows = collect([]);
        foreach ($collections as $collection) {
            $collection = self::getDetail($collection);
            $collection->total_debt_1311_begin = 0;
            $collection->amount_left_to_pay = $collection->total_debt_1311_begin + $collection->total_payable + $collection->adjust_debt_has - $collection->total_returned_debt - $collection->total_paid - $collection->adjust_debt;
            $collection->total_adjust_debt_has = $collection->adjust_debt_has + $collection->total_payable;
            $collection->total_return = $collection->total_returned_debt + $collection->adjust_debt + $collection->total_paid;
            $collection->amount_left_to_exchange = $collection->amount_left_to_pay * $collection->exchange_rate;
            $rows->add($collection);
        }
        return $rows;
    }

    /**
     * @param $query
     * @param $request
     * @param $rule_contract
     * @return \Illuminate\Database\Query\Builder
     */
    public static function permissionsFilterDataSupplierNation($query, $request, $type = null)
    {
        $user = FacadesAuth::user();

        if ($user->can('Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài theo tổng công ty')) {

        } elseif ($user->can('Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài theo công ty')) {
            $query->where('company_id', $user->info->company_id);
        } elseif ($user->can('Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài theo phòng ban')) {
            $department_ids = EmployeeManageDepartment::where('employee_id',
                $user->id)->pluck('department_id')->toArray();
            $query->whereIn('department_id', $department_ids);
        } elseif ($user->can('Bảng đối chiếu công nợ 1 nhà cung cấp nước ngoài theo bộ phận')) {
            $part_ids = EmployeeManagePart::where('employee_id', $user->id)->pluck('part_id')->toArray();
            $query->whereIn('part_id', $part_ids);
        } else {
            if (empty($request->employees)) {
                $query->where('contract_created_by', $user->id);
            }
        }

        if (!empty($request->companies)) {
            $query->whereIn('company_id', $request->companies);
        }

        if (!empty($request->departments)) {
            $query->whereIn('department_id', $request->departments);
        }

        if (!empty($request->parts) && !in_array('not_in_part', $request->parts)) {
            $query->whereIn('part_id', $request->parts);
        }

        if (!empty($request->employees)) {
            if (is_array($request->employees)) {
                $query->whereIn('contract_created_by', $request->employees);
            } else {
                $query->where('contract_created_by', $request->employees);
            }
        }

        if ((!empty($request->customers))) {
            $query->whereIn('supplier_id', $request->customers);
        }

        if (!empty($request->contract_code)) {
            $query->where('contractable_code', $request->contract_code);
        }

        if ($request->firm_warranty_code) {
            $query->where('contractable_code', 'like', '%' . $request->firm_warranty_code . '%')
                ->where('contractable_type', FirmWarrantyConfirm::class);
        }

        if ($request->inventory_discrepancy_handling_import_code) {
            $query->where('contractable_code', 'like', '%' . $request->inventory_discrepancy_handling_import_code . '%')
                ->where('contractable_type', InventoryDiscrepancyHandlingImport::class);
        }


        if (!$type && !empty($request->endDate)) {
            $query->whereDate('invoiceable_date_accounting', '<', addDay($request->endDate));
        }

        return $query;
    }

    /**
     * @param $query
     * @param $request
     * @param $rule_contract
     * @return \Illuminate\Database\Query\Builder
     */
    public static function permissionsFilterDataSupplier($query, $request, $type = null)
    {
        $user = FacadesAuth::user();

        if ($user->can('Bảng đối chiếu công nợ 1 nhà cung cấp trong nước theo tổng công ty')) {

        } elseif ($user->can('Bảng đối chiếu công nợ 1 nhà cung cấp trong nước theo công ty')) {
            $query->where('company_id', $user->info->company_id);
        } elseif ($user->can('Bảng đối chiếu công nợ 1 nhà cung cấp trong nước theo phòng ban')) {
            $department_ids = EmployeeManageDepartment::where('employee_id',
                $user->id)->pluck('department_id')->toArray();
            $query->whereIn('department_id', $department_ids);
        } elseif ($user->can('Bảng đối chiếu công nợ 1 nhà cung cấp trong nước theo bộ phận')) {
            $part_ids = EmployeeManagePart::where('employee_id', $user->id)->pluck('part_id')->toArray();
            $query->whereIn('part_id', $part_ids);
        } else {
            if (empty($request->employees)) {
                $query->where('contract_created_by', $user->id);
            }
        }

        if ((!empty($request->customers))) {
            $query->whereIn('supplier_id', $request->customers);
        }

        if (!empty($request->companies)) {
            $query->whereIn('company_id', $request->companies);
        }

        if (!empty($request->departments)) {
            $query->whereIn('department_id', $request->departments);
        }

        if (!empty($request->parts) && !in_array('not_in_part', $request->parts)) {
            $query->whereIn('part_id', $request->parts);
        }

        if (!empty($request->employees)) {
            if (is_array($request->employees)) {
                $query->whereIn('contract_created_by', $request->employees);
            } else {
                $query->where('contract_created_by', $request->employees);
            }
        }

        // if ((!empty($request->customers))) {
        //     $query->whereIn('supplier_id', $request->customers);
        // }

        if (!empty($request->contract_code)) {
            $query->where('contractable_code', 'LIKE', '%' . $request->contract_code . '%');
        }

        if ($request->firm_warranty_code) {
            $query->where('contractable_code', 'like', '%' . $request->firm_warranty_code . '%')
                ->where('contractable_type', FirmWarrantyConfirm::class);
        }

        if ($request->inventory_discrepancy_handling_import_code) {
            $query->where('contractable_code', 'like', '%' . $request->inventory_discrepancy_handling_import_code . '%')
                ->where('contractable_type', InventoryDiscrepancyHandlingImport::class);
        }

//        if (!empty($request->startDate)) {
//            $query->whereDate('invoiceable_date_accounting', '>=', $request->startDate);
//        }

        if (!$type && !empty($request->endDate)) {
            $query->whereDate('invoiceable_date_accounting', '<', addDay($request->endDate));
        }

        return $query;
    }
}

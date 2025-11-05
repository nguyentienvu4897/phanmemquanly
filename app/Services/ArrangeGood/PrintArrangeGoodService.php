<?php

namespace App\Services\ArrangeGood;

use App\Contract;
use App\Employee;
use App\Model\Accounting\Account;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\DeclareDebtBeginning;
use App\Model\Common\Company;
use App\Model\Common\Department;
use App\Model\Common\Part;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\IncomeExpenditure\BillIncomeReport;
use App\Model\IncomeExpenditure\BillPayment;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\Customer;
use App\Model\Sale\LiquidationRecord;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceAccounting;
use App\Model\Sale\ServiceContract;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use Auth;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class PrintArrangeGoodService
{
    // in báo cáo bốc xếp theo nhà cung cấp
    /**
     * @param $data
     * @param $type
     * @return string
     */
    public static function getReportArrangeGoodBySupplierTable($data, $sum_total_money)
    {
        $rows = '';
        $rows .= '<tr>';
        $rows .= '<td style="border:1px solid black; text-align: left" ></td>';
        $rows .= '<td style="border:1px solid black; text-align: center; font-weight: bold" colspan="5" >Tổng cộng</td>';
        $rows .= '<td style="border:1px solid black; text-align: right; font-weight: bold" >'.formatCurrency($sum_total_money) .'</td>';
        foreach ($data as $item) {
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; text-align: center" ><b>' . $item['stt'] . '</b></td>';
            $rows .= '<td style="border:1px solid black" colspan="5"><b>' . ($item['supplier'] ? str_replace('&',
                    ' &amp; ', $item['supplier']) : '-'). '</b></td>';
            $rows .= '<td style="border:1px solid black; text-align: right"><b>'.$item['total_cost'].'</b></td>';
            $rows .= '</tr>';

            foreach ($item['details'] as $row) {
                $rows .= '<tr>';
                $rows .= '<td style="border:1px solid black; text-align: center" >' . $row['stt'] . '</td>';
                $rows .= '<td style="border:1px solid black" >' . $row['ngay_hach_toan'] . '</td>';
                $rows .= '<td style="border:1px solid black" >' . $row['phieu_hach_toan'] . '</td>';
                $rows .= '<td style="border:1px solid black" >' . $row['phieu_nhap_xuat'] . '</td>';
                $rows .= '<td style="border:1px solid black" >' . $row['khoi_luong_hang'] . '</td>';
                $rows .= '<td style="border:1px solid black" >' . $row['loai_boc_xep'] . '</td>';
                $rows .= '<td style="border:1px solid black; text-align: right" >' . $row['so_tien'] . '</td>';
                $rows .= '</tr>';
            }
        }

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 70px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px"><b>Ngày</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 150px"><b>Phiếu hạch toán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 150px"><b>Phiếu nhập/xuất</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 70px"><b>Khối lượng hàng (tấn)</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px"><b>Loại bốc xếp</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Số tiền</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows . '

            </tbody>
        </table>';

        return $result;
    }

    // in báo cáo bốc xếp theo nhân viên
    public static function getReportArrangeGoodByEmployeeTable($data)
    {
        $rows = '';
        $rows .= '<tr>';
        $rows .= '<td style="border:1px solid black; text-align: left" ></td>';
        $rows .= '<td style="border:1px solid black; text-align: center" ><b>Tổng cộng</b></td>';
        $rows .= '<td style="border:1px solid black; text-align: right" ><b>'.formatCurrency($data->sum('total_employee_price')) .'</b></td>';

        $rows .= '</tr>';
        foreach ($data as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' .$item->employee_name. '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right">' .formatCurrency($item->total_employee_price). '</td>';
            $rows .= '</tr>';
        }

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 90px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px"><b>Nhân viên</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px"><b>Số tiền</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows . '

            </tbody>
        </table>';

        return $result;
    }

    // in báo cáo bốc xếp chi tiết theo nhân viên
    public static function getReportArrangeGoodByDetailEmployeeTable($data, $type = 'print')
    {
        $rows = '';

        foreach ($data as $index => $item) {
            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' .$item->employee_name. '</td>';
            $rows .= '<td style="border:1px solid black">' .Carbon::parse($item->invoiceable_date_accounting)->format('d/m/Y'). '</td>';
            $rows .= '<td style="border:1px solid black" >' .$item->code. '</td>';
            $rows .= '<td style="border:1px solid black">' .Carbon::parse($item->date_arrange)->format('d/m/Y'). '</td>';
            $rows .= '<td style="border:1px solid black" >' .$item->parent_code. '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right" >' .($item->weight). '</td>';
            $rows .= '<td style="border:1px solid black" >' .($item->arrange_type_name). '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right" >' . ($type == 'print' ? formatCurrency($item->employee_price) : ($item->employee_price)). '</td>';

            $rows .= '</tr>';
        }

        $result = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 70px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px"><b>Nhân viên</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Ngày hạch toán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 150px"><b>Phiếu hạch toán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Ngày bốc xếp</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 150px"><b>Phiếu nhập/xuất</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 170px"><b>Khối lượng hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px"><b>Loại bốc xếp</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 120px"><b>Số tiền</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows . '

            </tbody>
        </table>';

        return $result;
    }
}

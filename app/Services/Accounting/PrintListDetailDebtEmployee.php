<?php

namespace App\Services\Accounting;

use App\Contract;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class PrintListDetailDebtEmployee
{
    /**
     * @param $data
     * @param $type
     * @return string
     */
    public function getTable($data, $request, $dept_begin, $debt_finish, $total_dept_amount, $total_has_amount, $total_dept)
    {
        //
        $rows = '';
        $summury = '';
        if ($request->type_report != 1) {
            $summury = '<tr>
             <td style="border:1px solid black; text-align: right" colspan="8" ><b>Số dư đầu kỳ</b></td>
             <td colspan="4"> </td>
             <td style="border:1px solid black; text-align: right"><b>'.($dept_begin > 0 ? number_format($dept_begin) : '-').'</b></td>
             <td style="border:1px solid black; text-align: right"><b>'.($dept_begin < 0 ? number_format($dept_begin) : '-').'</b></td>
 <td style="border:1px solid black; text-align: right" colspan="2" ><b></b></td>
</tr>';

            foreach ($total_dept as $dept) {
                $summury .= '<tr>
             <td style="border:1px solid black; text-align: right" colspan="8" ><b>Tổng phát sinh</b></td>
                 <td> '.$dept['currency_name'].'</td>
                 <td style="border:1px solid black; text-align: right"><b>
                 '.( ( ($dept['total_dept_money'] - $dept['total_has_money']) > 0 && $dept['currency_id'] != 1) ?
                        number_format(($dept['total_dept_money'] - $dept['total_has_money'])) : '-').'</b></td>
<td style="border:1px solid black; text-align: right"><b>
                 '.( ( ($dept['total_dept_money'] - $dept['total_has_money']) < 0 && $dept['currency_id'] != 1) ?
                        number_format(abs($dept['total_dept_money'] - $dept['total_has_money'])) : '-').'</b></td>
                 <td></td>
                 <td style="border:1px solid black; text-align: right"><b>
                 '.( ( ($dept['total_dept_money_exchange'] - $dept['total_has_money_exchange']) > 0) ?
                        number_format(($dept['total_dept_money_exchange'] - $dept['total_has_money_exchange'])) : '-').'</b></td>
                  <td style="border:1px solid black; text-align: right"><b>
                 '.( ( ($dept['total_dept_money_exchange'] - $dept['total_has_money_exchange']) < 0) ?
                        number_format(abs($dept['total_dept_money_exchange'] - $dept['total_has_money_exchange'])) : '-').'</b></td>
                      <td colspan="2"></td>
</tr>';

            }

            $summury .= '<tr>
             <td style="border:1px solid black; text-align: right" colspan="8" ><b>Số dư cuối kỳ</b></td>
 <td colspan="4"> </td>
              <td style="border:1px solid black; text-align: right"><b>'.($debt_finish > 0 ? number_format($debt_finish) : '-').'</b></td>
              <td style="border:1px solid black; text-align: right"><b>'.($debt_finish < 0 ? number_format(abs($debt_finish)) : '-').'</b></td>
 <td colspan="2"> </td>
</tr>';

        } else {
            $summury = '<tr>
             <td style="border:1px solid black; text-align: right" colspan="8" ><b>Số dư đầu kỳ</b></td>
             <td style="border:1px solid black; text-align: right"><b>'.($dept_begin > 0 ? number_format($dept_begin) : '-').'</b></td>
             <td style="border:1px solid black; text-align: right"><b>'.($dept_begin < 0 ? number_format($dept_begin) : '-').'</b></td>
        <td style="border:1px solid black; text-align: right" colspan="2" ><b></b></td>
</tr>';
            $summury .= '<tr>
             <td style="border:1px solid black; text-align: right" colspan="8" ><b>Tổng phát sinh</b></td>
             <td style="border:1px solid black; text-align: right"><b>'.($total_dept_amount > 0 ? number_format($total_dept_amount) : '-').'</b></td>
             <td style="border:1px solid black; text-align: right"><b>'.($total_has_amount > 0 ? number_format($total_has_amount) : '-').'</b></td>
             <td style="border:1px solid black; text-align: right" colspan="2" ><b></b></td>

</tr>';

            $summury .= '<tr>
             <td style="border:1px solid black; text-align: right" colspan="8" ><b>Số dư cuối kỳ</b></td>
              <td style="border:1px solid black; text-align: right"><b>'.($debt_finish > 0 ? number_format($debt_finish) : '-').'</b></td>
              <td style="border:1px solid black; text-align: right"><b>'.($debt_finish < 0 ? number_format(abs($debt_finish)) : '-').'</b></td>
 <td colspan="2"> </td>
</tr>';

        }

        foreach ($data as $index => $item) {

            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; text-align: left" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . ($item->contractable ? str_replace('&',
                    ' &amp; ', $item->contractable->code) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black" >' . ($item->contractable ? str_replace('&',
                    ' &amp; ', $item->contractable->customer_name) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black">' . ($item->invoiceable_date_accounting ? Carbon::parse($item->invoiceable_date_accounting)->format('d/m/Y') : '') . '</td>';
            $rows .= '<td style="border:1px solid black" >' . ($item->invoiceable_link) . '</td>';
            $rows .= '<td style="border:1px solid black">' . ($item->obj_employee ? $item->obj_employee->info->fullname : '') . '</td>';
            $rows .= '<td style="border:1px solid black">' . ($item->obj_employee_department ? $item->obj_employee_department->name : '') . '</td>';
            $rows .= '<td style="border:1px solid black">' . ($item->invoiceable->note) . '</td>';
            if ($request->type_report != 1) {
                $rows .= '<td style="border:1px solid black">' . ($item->currency->name) . '</td>';
                $rows .= '<td style="border:1px solid black">' . (($item->type == 1 && $item->currency_id != 1) ? number_format($item->money_value) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black">' . (($item->type == 2 && $item->currency_id != 1) ? number_format($item->money_value) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black">' . number_format($item->exchange_rate) . '</td>';

            }
            $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->type == 1 ? (number_format($item->money_value_exchange)) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->type == 2 ? (number_format($item->money_value_exchange)) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->refs->implode('identify_number', ', ')) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->refs->implode('name', ', ')) . '</td>';

            $rows .= '</tr>';

        }

        if ($request->type_report == 1) {
            $trHead = ' <tr>
  <td style="text-align: center; border: 1px solid black; width: 95px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Đơn hàng/Hợp đồng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Khách hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Ngày hạch toán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Số chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>NVKD</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Phòng ban</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Ghi chú</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2" ><b>Phát sinh nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Phát sinh có</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" colspan="2"><b>Tài khoản đối ứng</b></td>
</tr>
 <tr>
                <td style="text-align: center; border: 1px solid black; width: 200px" ><b>Tài khoản</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" ><b>Tên tài khoản</b></td>
                </tr>
';
        } else {
            $trHead = ' <tr>
                        <td style="text-align: center; border: 1px solid black; width: 95px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Đơn hàng/Hợp đồng</b></td>
                                        <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Khách hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Ngày hạch toán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Số chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>NVKD</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Phòng ban</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Ghi chú</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2" ><b>Loại tiền</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" colspan="2" ><b>Số phát sinh ngoại tệ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2" ><b>Tỷ giá</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" colspan="2"><b>Số phát sinh VNĐ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" colspan="2"><b>Tài khoản đối ứng</b></td>
</tr>
<tr>
 <td style="text-align: center; border: 1px solid black; width: 200px" ><b>Nợ</b></td>
 <td style="text-align: center; border: 1px solid black; width: 200px" ><b>Có</b></td>
 <td style="text-align: center; border: 1px solid black; width: 200px" ><b>Nợ</b></td>
 <td style="text-align: center; border: 1px solid black; width: 200px" ><b>Có</b></td>
 <td style="text-align: center; border: 1px solid black; width: 200px" ><b>Tài khoản</b></td>
 <td style="text-align: center; border: 1px solid black; width: 200px" ><b>Tên tài khoản</b></td>
</tr>
';
        }

        $result = '<table style="width: 100%">
            <thead>
               ' . $trHead . '
            </thead>
            <tbody>'
            . $summury . $rows .
            '
            </tbody>
        </table>';

        return $result;
    }

    public function getTableForExcel($data, $request, $dept_begin, $debt_finish, $total_dept_amount, $total_has_amount, $total_dept)
    {
        //
        $rows = '';
        $summury = '';
        if ($request->type_report != 1) {
            $summury = '<tr>
             <td style="border:1px solid black; text-align: right" colspan="8" ><b>Số dư đầu kỳ</b></td>
             <td colspan="4"> </td>
             <td style="border:1px solid black; text-align: right"><b>'.($dept_begin > 0 ? ($dept_begin) : '-').'</b></td>
             <td style="border:1px solid black; text-align: right"><b>'.($dept_begin < 0 ? ($dept_begin) : '-').'</b></td>
 <td style="border:1px solid black; text-align: right" colspan="2" ><b></b></td>
</tr>';

            foreach ($total_dept as $dept) {
                $summury .= '<tr>
             <td style="border:1px solid black; text-align: right" colspan="8" ><b>Tổng phát sinh</b></td>
                 <td> '.$dept['currency_name'].'</td>
                 <td style="border:1px solid black; text-align: right"><b>
                 '.( ( ($dept['total_dept_money'] - $dept['total_has_money']) > 0 && $dept['currency_id'] != 1) ?
                        (($dept['total_dept_money'] - $dept['total_has_money'])) : '-').'</b></td>
<td style="border:1px solid black; text-align: right"><b>
                 '.( ( ($dept['total_dept_money'] - $dept['total_has_money']) < 0 && $dept['currency_id'] != 1) ?
                        (abs($dept['total_dept_money'] - $dept['total_has_money'])) : '-').'</b></td>
                 <td></td>
                 <td style="border:1px solid black; text-align: right"><b>
                 '.( ( ($dept['total_dept_money_exchange'] - $dept['total_has_money_exchange']) > 0) ?
                        (($dept['total_dept_money_exchange'] - $dept['total_has_money_exchange'])) : '-').'</b></td>
                  <td style="border:1px solid black; text-align: right"><b>
                 '.( ( ($dept['total_dept_money_exchange'] - $dept['total_has_money_exchange']) < 0) ?
                        (abs($dept['total_dept_money_exchange'] - $dept['total_has_money_exchange'])) : '-').'</b></td>
                      <td colspan="2"></td>
</tr>';

            }

            $summury .= '<tr>
             <td style="border:1px solid black; text-align: right" colspan="8" ><b>Số dư cuối kỳ</b></td>
 <td colspan="4"> </td>
              <td style="border:1px solid black; text-align: right"><b>'.($debt_finish > 0 ? ($debt_finish) : '-').'</b></td>
              <td style="border:1px solid black; text-align: right"><b>'.($debt_finish < 0 ? (abs($debt_finish)) : '-').'</b></td>
 <td colspan="2"> </td>
</tr>';

        } else {
            $summury = '<tr>
             <td style="border:1px solid black; text-align: right" colspan="8" ><b>Số dư đầu kỳ</b></td>
             <td style="border:1px solid black; text-align: right"><b>'.($dept_begin > 0 ? ($dept_begin) : '-').'</b></td>
             <td style="border:1px solid black; text-align: right"><b>'.($dept_begin < 0 ? ($dept_begin) : '-').'</b></td>
        <td style="border:1px solid black; text-align: right" colspan="2" ><b></b></td>
</tr>';
            $summury .= '<tr>
             <td style="border:1px solid black; text-align: right" colspan="8" ><b>Tổng phát sinh</b></td>
             <td style="border:1px solid black; text-align: right"><b>'.($total_dept_amount > 0 ? ($total_dept_amount) : '-').'</b></td>
             <td style="border:1px solid black; text-align: right"><b>'.($total_has_amount > 0 ? ($total_has_amount) : '-').'</b></td>
             <td style="border:1px solid black; text-align: right" colspan="2" ><b></b></td>

</tr>';

            $summury .= '<tr>
             <td style="border:1px solid black; text-align: right" colspan="8" ><b>Số dư cuối kỳ</b></td>
              <td style="border:1px solid black; text-align: right"><b>'.($debt_finish > 0 ? ($debt_finish) : '-').'</b></td>
              <td style="border:1px solid black; text-align: right"><b>'.($debt_finish < 0 ? (abs($debt_finish)) : '-').'</b></td>
 <td colspan="2"> </td>
</tr>';

        }

        foreach ($data as $index => $item) {

            $rows .= '<tr>';
            $rows .= '<td style="border:1px solid black; text-align: left" >' . ($index + 1) . '</td>';
            $rows .= '<td style="border:1px solid black" >' . ($item->contractable ? str_replace('&',
                    ' &amp; ', $item->contractable->code) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black" >' . ($item->contractable ? str_replace('&',
                    ' &amp; ', $item->contractable->customer_name) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black">' . ($item->invoiceable_date_accounting ? Carbon::parse($item->invoiceable_date_accounting)->format('d/m/Y') : '') . '</td>';
            $rows .= '<td style="border:1px solid black" >' . ($item->invoiceable_link) . '</td>';
            $rows .= '<td style="border:1px solid black">' . ($item->obj_employee ? $item->obj_employee->info->fullname : '') . '</td>';
            $rows .= '<td style="border:1px solid black">' . ($item->obj_employee_department ? $item->obj_employee_department->name : '') . '</td>';
            $rows .= '<td style="border:1px solid black">' . ($item->invoiceable->note) . '</td>';
            if ($request->type_report != 1) {
                $rows .= '<td style="border:1px solid black">' . ($item->currency->name) . '</td>';
                $rows .= '<td style="border:1px solid black">' . (($item->type == 1 && $item->currency_id != 1) ? ($item->money_value) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black">' . (($item->type == 2 && $item->currency_id != 1) ? ($item->money_value) : '-') . '</td>';
                $rows .= '<td style="border:1px solid black">' . ($item->exchange_rate) . '</td>';

            }
            $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->type == 1 ? (($item->money_value_exchange)) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->type == 2 ? (($item->money_value_exchange)) : '-') . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->refs->implode('identify_number', ', ')) . '</td>';
            $rows .= '<td style="border:1px solid black; text-align: right" >' . ($item->refs->implode('name', ', ')) . '</td>';

            $rows .= '</tr>';

        }

        if ($request->type_report == 1) {
            $trHead = ' <tr>
  <td style="text-align: center; border: 1px solid black; width: 95px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Đơn hàng/Hợp đồng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Khách hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Ngày hạch toán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Số chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>NVKD</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Phòng ban</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Ghi chú</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2" ><b>Phát sinh nợ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Phát sinh có</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" colspan="2"><b>Tài khoản đối ứng</b></td>
</tr>
 <tr>
                <td style="text-align: center; border: 1px solid black; width: 200px" ><b>Tài khoản</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" ><b>Tên tài khoản</b></td>
                </tr>
';
        } else {
            $trHead = ' <tr>
                        <td style="text-align: center; border: 1px solid black; width: 95px" rowspan="2"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Đơn hàng/Hợp đồng</b></td>
                                        <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Khách hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Ngày hạch toán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Số chứng từ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>NVKD</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Phòng ban</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2"><b>Ghi chú</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2" ><b>Loại tiền</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" colspan="2" ><b>Số phát sinh ngoại tệ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" rowspan="2" ><b>Tỷ giá</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" colspan="2"><b>Số phát sinh VNĐ</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 200px" colspan="2"><b>Tài khoản đối ứng</b></td>
</tr>
<tr>
 <td style="text-align: center; border: 1px solid black; width: 200px" ><b>Nợ</b></td>
 <td style="text-align: center; border: 1px solid black; width: 200px" ><b>Có</b></td>
 <td style="text-align: center; border: 1px solid black; width: 200px" ><b>Nợ</b></td>
 <td style="text-align: center; border: 1px solid black; width: 200px" ><b>Có</b></td>
 <td style="text-align: center; border: 1px solid black; width: 200px" ><b>Tài khoản</b></td>
 <td style="text-align: center; border: 1px solid black; width: 200px" ><b>Tên tài khoản</b></td>
</tr>
';
        }

        $result = '<table style="width: 100%">
            <thead>
               ' . $trHead . '
            </thead>
            <tbody>'
            . $summury . $rows .
            '
            </tbody>
        </table>';

        return $result;
    }

    public function print($data, $request, $dept_begin, $debt_finish, $total_dept_amount, $total_has_amount, $total_dept) {
        $result = [];
        $result['CHI_TIET'] = $this->getTable($data, $request, $dept_begin, $debt_finish, $total_dept_amount, $total_has_amount, $total_dept);
        $result['CONG_TY'] = $request->company_id ? \App\Model\Common\Company::find($request->company_id)->name : '';
        $result['PHONG_BAN'] = $request->department_id ? \App\Model\Common\Department::find($request->department_id)->name : '';
        $result['TAI_KHOAN'] = \App\Model\Accounting\Account::query()->find($request->account_id)->name;
        $result['MAU'] = $request->type_report == 1 ? 'VNĐ' : 'Ngoại tệ';
        $result['TU_NGAY'] = $request->date_from;
        $result['DEN_NGAY'] = $request->date_to;
        $result['NGAY'] = date('d');
        $result['THANG'] = date('m');
        $result['NAM'] = date('Y');

        return $result;
    }
}

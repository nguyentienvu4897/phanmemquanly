<?php

namespace App\Services\Accounting;

use App\Model\Accounting\AccountDetail;
use Carbon\Carbon;

class PrintBillCommissionSettlementMonth
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function getData4Print()
    {
       $data = $this->data;

        $table = '';
        $table = $table . '<tr>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black" colspan="5">Tổng cộng</td>';
        $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">'.formatCurrency($data['sum_commission_month']).'</td>';


        foreach ($data->employees as $index => $employee) {
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' . $employee->employee_code . ' - ' . $employee->employee_name  . '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black"></td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black"></td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black"></td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">'.formatCurrency($employee->sum_commission_month).'</td>';
            $table = $table . '</tr>';




            foreach ($employee->contracts as $i => $contract) {
                $stringExportCode = '';
                if($contract->exportable_id) {
                    $stringExportCode .= $contract->exportable_code .' ('. $contract->exportable_request_code . ')';
                }

                $table = $table . '<tr>';
                $table = $table . '<td style="text-align: center;  border: 1px solid black">' .($index + 1). '.' .( $i+1 ). '</td>';
                $table = $table . '<td style="text-align: left; border: 1px solid black">' . $contract->contractable_code . '</td>';
                $table = $table . '<td style="text-align: left; border: 1px solid black">' . $contract->customer_code . ' - ' . $contract->customer_name  . '</td>';
                $table = $table . '<td style="text-align: left;border: 1px solid black">'.$stringExportCode.'</td>';
                $table = $table . '<td style="text-align: left;  border: 1px solid black">'.($contract->exportable_date_accounting ? Carbon::parse($contract->exportable_date_accounting)->format('d/m/Y') : '').'</td>';
                $table = $table . '<td style="text-align: right;  border: 1px solid black">'.formatCurrency($contract->commission_month).'</td>';
                $table = $table . '</tr>';
            }

        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Nhân viên</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Khách hàng</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Phiếu xuất</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Ngày xuất hàng</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Hoa hồng tháng</b></td>
            </tr>

            ' . $table . '

            </tbody>
        </table>';

        return $result;
    }

    public function getData4Excel()
    {
        $data = $this->data;

        $countRows = 0;

        $table = '';
        $table = $table . '<tr>';
        $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black" colspan="5">Tổng cộng</td>';
        $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">'.formatCurrency($data['sum_commission_month']).'</td>';


        foreach ($data->employees as $index => $employee) {
            $table = $table . '<tr>';
            $table = $table . '<td style="text-align: center; font-weight: bold; border: 1px solid black">' .($index + 1). '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black">' . $employee->employee_code . ' - ' . $employee->employee_name  . '</td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black"></td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black"></td>';
            $table = $table . '<td style="text-align: left; font-weight: bold; border: 1px solid black"></td>';
            $table = $table . '<td style="text-align: right; font-weight: bold; border: 1px solid black">'.($employee->sum_commission_month).'</td>';
            $table = $table . '</tr>';

            $countRows += 1;

            foreach ($employee->contracts as $i => $contract) {
                $stringExportCode = '';
                if($contract->exportable_id) {
                    $stringExportCode .= $contract->exportable_code .' ('. $contract->exportable_request_code . ')';
                }

                $table = $table . '<tr>';
                $table = $table . '<td style="text-align: center;  border: 1px solid black">' .($index + 1). '.' .( $i+1 ). '</td>';
                $table = $table . '<td style="text-align: left; border: 1px solid black">' . $contract->contractable_code . '</td>';
                $table = $table . '<td style="text-align: left; border: 1px solid black">' . str_replace('&', ' &amp; ', $contract->customer_code . ' - ' . $contract->customer_name)  . '</td>';
                $table = $table . '<td style="text-align: left;border: 1px solid black">'.$stringExportCode.'</td>';
                $table = $table . '<td style="text-align: left;  border: 1px solid black">'.($contract->exportable_date_accounting ? Carbon::parse($contract->exportable_date_accounting)->format('d/m/Y') : '').'</td>';
                $table = $table . '<td style="text-align: right;  border: 1px solid black">'.($contract->commission_month).'</td>';
                $table = $table . '</tr>';

                $countRows += 1;
            }

        }

        $result = '<table style="width: 100%">
            <tbody>
            <tr>
                <td style="text-align: center; width: 60px; border: 1px solid black"><b>STT</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Nhân viên</b></td>
                <td style="text-align: center; width: 200px; border: 1px solid black"><b>Khách hàng</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Phiếu xuất</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Ngày xuất hàng</b></td>
                <td style="text-align: center; width: 160px; border: 1px solid black"><b>Hoa hồng tháng</b></td>
            </tr>

            ' . $table . '

            </tbody>
        </table>';

        return [$result, $countRows];
    }

}

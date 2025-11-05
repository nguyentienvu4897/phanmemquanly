<?php

namespace App\Services\Contracts;

use App\Model\Sale\ServiceContract;
use Carbon\Carbon;

class ContractPrintService
{
    public function getTableListContractWaitingSettlement($data) {
        $table = '';
        foreach ($data as $index => $item) {
            if ($item->product_export_code) {
                $product_export_code = $item->product_export_code. '('.$item->product_export_request_code.')';
            } else {
                $product_export_code = '-';
            }

            $table .= '<tr>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . ($index + 1) . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . str_replace('&', ' &amp; ', $item->contractable->code). '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . $item->valid_date->format("d/m/Y") . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . ( str_replace('&', ' &amp; ', $item->customer_code) . " - " . str_replace('&', ' &amp; ', $item->customer_name)) . '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . $item->employee_name. '</td>';
            $table .= '<td style="vertical-align: center; word-wrap: break-word; border: 1px solid black">' . str_replace('&', ' &amp; ', $item->department->name) . '</td>';
            $table .= '</tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 50px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 320px"><b>Đơn hàng/Hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 100px"><b>Ngày hiệu lực</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 450px"><b>Khách hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 220px"><b>NVKD</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 320px"><b>Phòng ban</b></td>

                </tr>

            </thead>
            <tbody>'
            . $table .
            '</tbody>
        </table>';

        return $result;
    }

    public function getTableListContractEligibleMonthlyAccounting($data) {
        $table = '';
        foreach ($data as $index => $item) {
            if ($item->product_export_code) {
                $product_export_code = $item->product_export_code. ($item->product_export_request_code);
            } else {
                $product_export_code = '-';
            }

            $table .= '<tr>';
            $table .= '<td style="border: 1px solid black">' . ($index + 1) . '</td>';
            $table .= '<td style="border: 1px solid black">' . $item->contractable->code . '</td>';
            $table .= '<td style="border: 1px solid black">' . $item->valid_date->format("d/m/Y") . '</td>';
            $table .= '<td style="border: 1px solid black">' . $product_export_code . '</td>';
            $table .= '<td style="border: 1px solid black">' . ($item->customer_code . " - " . str_replace('&', ' &amp; ', $item->customer_name)) . '</td>';
            $table .= '<td style="border: 1px solid black">' . number_format($item->amount_commission_condition) . '</td>';
            $table .= '<td style="border: 1px solid black">' . number_format($item->amount_paid) . '</td>';
            $table .= '<td style="border: 1px solid black">' . number_format($item->sum_has_3524 - $item->sum_debt_3524) . '</td>';
            $table .= '<td style="border: 1px solid black">' . $item->employee_name. '</td>';
            $table .= '<td style="border: 1px solid black">' . $item->department->name . '</td>';
            $table .= '</tr>';
        }

        $result = '<table style="width: 100%;">
            <thead>
                <tr>
                    <td style="text-align: center; border: 1px solid black; width: 95px"><b>STT</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 220px"><b>Đơn hàng/Hợp đồng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 220px"><b>Ngày hiệu lực</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 220px"><b>Phiếu xuất hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 220px"><b>Khách hàng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 220px"><b>Điều kiện hưởng HH tháng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 220px"><b>Số tiền đã thanh toán</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 220px"><b>Số dư hoa hồng tháng</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 220px"><b>NVKD</b></td>
                    <td style="text-align: center; border: 1px solid black; width: 220px"><b>Phòng ban</b></td>
                </tr>

            </thead>
            <tbody>'
            . $table .
            '</tbody>
        </table>';

        return $result;
    }
}

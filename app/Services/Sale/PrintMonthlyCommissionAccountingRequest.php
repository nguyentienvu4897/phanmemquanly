<?php

namespace App\Services\Sale;

use App\Contract;
use App\Employee;
use App\Model\Common\ReportTemplate;
use App\Model\Sale\Customer;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\User;

class PrintMonthlyCommissionAccountingRequest
{
    public function handlePrint($data)
    {
        $template = ReportTemplate::where('id', ReportTemplate::YEU_CAU_HACH_TOAN_HOA_HONG_THANG)->firstOrFail();
        $template = fillReport($template->template, $this->getPrintData($data));
        $template = clearNull($template);

        return $template;
    }

    public function getPrintData($data)
    {
        $employee_create = $data->employee_create;
        $result['CHI_TIET'] = $this->getTable($data);
        $result['LOGO'] = $employee_create->info->company->logo;
        $result['CONG_TY'] = $employee_create->info->company->name;
        $result['DIA_CHI_CONG_TY'] = $employee_create->info->company->address;
        $result['MA_PHIEU'] = $data->code;
        $result['DIEN_GIAI'] = $data->note;
        $result['NGUOI_LAP'] = $employee_create->info->fullname;
        $result['PHONG_BAN'] = $data->department->name;

        return $result;
    }

    public function getTable($data)
    {
        $result = '';
        $rows = '';
        $amount = 0;

        foreach ($data->details as $key => $item) {
            if ($data->status != 4) {
                $monthly_commission_balance = $item->sum_has_3524 - $item->sum_debt_3524;
            } else {
                $monthly_commission_balance = $item->monthly_commission_balance;
            }

            $rows = $rows . '<tr>';
            $rows = $rows . '<td style="text-align: center">' . ($key + 1) . '</td>';
            $rows = $rows . '<td style="vertical-align: top">' . $item->contractable_code . '</td>';
            $rows = $rows . '<td style="vertical-align: top">' . $item->product_export_request_code . '</td>';
            $rows = $rows . '<td style="vertical-align: top">' . ($item->customer_code. ' - ' .$item->customer_name) . '</td>';
            $rows = $rows . '<td style="vertical-align: top; text-align: right">' . formatCurrency($item->amount_commission_condition) . '</td>';
            $rows = $rows . '<td style="vertical-align: top; text-align: right">' . formatCurrency($item->amount_paid) . '</td>';
            $rows = $rows . '<td style="vertical-align: top; text-align: right">' . formatCurrency($monthly_commission_balance) . '</td>';
            $rows = $rows . '</tr>';

            $amount += $monthly_commission_balance;

        }

        $result .= '<table style="width: 100%">
            <thead>
                <tr style="font-size: 20px">
                    <td style="text-align: center"><b>STT</b></td>
                    <td style="text-align: center"><b>Đơn hàng/Hợp đồng</b></td>
                    <td style="text-align: center"><b>PYCXH</b></td>
                    <td style="text-align: center"><b>Khách hàng</b></td>
                    <td style="text-align: center"><b>Điều kiện hưởng HH tháng</b></td>
                    <td style="text-align: center"><b>Số tiền đã thanh toán</b></td>
                    <td style="text-align: center"><b>Số dư hoa hồng tháng</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '<tr>
                <td colspan="6" style="text-align: right; font-weight: bold">Tổng</td>
                <td style="text-align: right; font-weight: bold">'.formatCurrency($amount).'</td>
            </tr>'.
            '</tbody>
        </table> <br>';

        return $result;
    }
}

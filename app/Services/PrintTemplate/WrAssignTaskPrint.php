<?php

namespace App\Services\PrintTemplate;

use App\Contract;
use App\Employee;
use App\Model\Common\CompanyAccount;
use App\Model\Common\Province;
use App\Model\Common\ReportTemplate;
use App\Model\Customers\WrAssignTask;
use App\Model\Customers\WrServiceQuotation;
use App\Model\Sale\Customer;
use App\Model\Sale\CustomerDemand;
use App\Quotation;
use Carbon\Carbon;
use App\Model\Sale\Firm\Quotation\FirmQuotationComboGroupOptionProduct;
use App\Model\Sale\NoteMaintenance;
use App\Model\Sale\Service;
use App\Model\Sale\ServiceMaintainLevel;

class WrAssignTaskPrint {

   // trạng thái phiếu giao việc
   public const STATUSES = [
        [
            'id' => WrAssignTask::DANG_GIAO,
            'name' => 'Đang giao',
            'type' => 'danger'
        ],
        [
            'id' => WrAssignTask::DANG_NHAP_KET_QUA,
            'name' => 'Đang nhập kết quả',
            'type' => 'warning'
        ],
        [
            'id' => WrAssignTask::DA_NHAP_KET_QUA,
            'name' => 'Đã nhập kết quả',
            'type' => 'success'
        ],
        [
            'id' => WrAssignTask::DANG_DUYET_KET_QUA,
            'name' => 'Đang duyệt kết quả',
            'type' => 'warning'
        ],
        [
            'id' => WrAssignTask::DA_DUYET_KET_QUA,
            'name' => 'Đã duyệt kết quả',
            'type' => 'success'
        ],
        [
            'id' => WrAssignTask::CHO_BKS_DUYET,
            'name' => 'Chờ BKS duyệt kết quả',
            'type' => 'warning'
        ],
        [
            'id' => WrAssignTask::DANG_DE_NGHI_THANH_TOAN,
            'name' => 'Đang đề nghị thanh toán',
            'type' => 'warning'
        ],
        [
            'id' => WrAssignTask::DA_THANH_TOAN,
            'name' => 'Đã thanh toán',
            'type' => 'success'
        ],
    ];

    public static function printList($objects)
    {
        $rows = '';
        foreach ($objects as $index => $item) {
            if (isset($item->status)) {
                $status = array_find_el(self::STATUSES, function($el) use ($item) {
                    return $el['id'] == $item->status;
                });
            }
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black; text-align: center" >' . ($index + 1) . '</td>';
            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->code)  . '</td>';
            if (isset($item->wr_service_contract)) {
                if($item->wr_service_contract->type == 1) {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->wr_service_contract->code)  . '</td>';
                } else {
                    $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->wr_service_contract->code)  . '</td>';
                }
            } else if (isset($item->assembly_request)) {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->assembly_request->firm_contract->code)  . '</td>';

            } else {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" ></td>';
            }


            if ($item->assembly_request_id) {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->assembly_request->code)  . '</td>';
            } else if ($item->assign_other_request_id) {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->assign_other_request->code)  . '</td>';
            } else {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" ></td>';
            }

            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->customer->code)  . ' - ' . str_replace('&', ' &amp; ', $item->customer_name) . '</td>';

            if ($item->wr_service_contract) {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->wr_service_contract->employee_create->fullname)  . ' - ' . str_replace('&', ' &amp; ', $item->wr_service_contract->employee_create->info->telephone) . '</td>';
            } else if ($item->assign_other_request) {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->assign_other_request->employee_create->fullname)  . ' - ' . str_replace('&', ' &amp; ', $item->assign_other_request->employee_create->info->telephone) . '</td>';
            } else {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->assembly_request->employee_create->fullname)  . ' - ' . str_replace('&', ' &amp; ', $item->assembly_request->employee_create->info->telephone) . '</td>';
            }

            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->employee_create->fullname)  . ' - ' . str_replace('&', ' &amp; ', $item->employee_create->info->telephone) . '</td>';

            if (isset($item->executors[0])) {
                $employee = Employee::query()->where('id', $item->executors[0]->employee_id)->first();

                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . str_replace('&', ' &amp; ', $item->executors[0]->employee_name)  . ' - ' . str_replace('&', ' &amp; ', $item->info->telephone ?? '') . '</td>';
            } else {
                $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" ></td>';
            }

            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . Carbon::parse($item->expected_start_time)->format('d/m/Y') . ' - ' .  Carbon::parse($item->expected_end_time)->format('d/m/Y') . '</td>';

            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . $item->sum_amount_rate_effort . '</td>';

            $rows .= '<td style="vertical-align: center; word-wrap: break-word; border:1px solid black" >' . ($status ? $status['name'] : '') . '</td>';
            $rows .= '</tr>';
        }

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 70px"><b>STT</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Số phiếu giao việc</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Số hợp đồng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Số phiếu yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 180px"><b>Khách hàng</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 280px"><b>Người yêu cầu</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Người lập</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Người thực hiện</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Thời gian dự kiến</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Tổng công định mức</b></td>
                    <td style="vertical-align: center; word-wrap: break-word; text-align: center; border: 1px solid black; width: 120px"><b>Trạng thái</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';

        return $table;
    }
}

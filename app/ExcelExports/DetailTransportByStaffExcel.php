<?php

namespace App\ExcelExports;

use App\Model\Warehouse\Warehouse;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use Maatwebsite\Excel\Concerns\WithEvents;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class DetailTransportByStaffExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $total, $filter, $user)
    {
        $this->data = $data;
        $this->total = $total;
        $this->filter = $filter;
        $this->user = $user;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $filter = $this->filter;
        $total = $this->total;
        $user = $this->user;
        $to_date = $filter['to_date'] ? Carbon::parse($filter['to_date'])->format('d/m/Y') : '';
        $from_date = $filter['from_date'] ? Carbon::parse($filter['from_date'])->format('d/m/Y') : '';
        if ($filter['template_id'] == 1) {
            $detail = $this->detail($data, $total);
        } else {
            $detail = $this->basic($data, $total);
        }
        return view('reports.exports.detail_transport_by_staff_export',
            compact('data', 'from_date', 'filter', 'to_date', 'total', 'detail', 'user'));
    }

    private function detail($data, $total) {
        $rows = '';
        foreach ($data as $index => $d) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center;border: 1px solid black; text-align: right; width: 60px"><b>' . ($index + 1) . '</b></td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black;text-align: left;" colspan="5"><b>' . str_replace('&', ' &amp; ', $d['name']) . '</b></td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;text-align: right;width: 150px;" ><b>' .$d['total_freight'] . '</b></td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black;"></td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black;"></td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black;"></td>';
            $rows .= '</tr>';
            foreach ($d['sub'] as $key => $v) {
                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center;border: 1px solid black; text-align: right; width: 60px;color: blue;"><b>' . ($index + 1) . '.'. ($key + 1) .'</b></td>';
                $rows .= '<td style="vertical-align: center; border: 1px solid black;text-align: left;color: blue;" colspan="5"><b>' . str_replace('&', ' &amp; ', $v['e_name']) . '</b></td>';
                $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;text-align: right;width: 100px;color: blue;" ><b>' .$v['total_freight'] . '</b></td>';
                $rows .= '<td style="vertical-align: center; border: 1px solid black;"></td>';
                $rows .= '<td style="vertical-align: center; border: 1px solid black;"></td>';
                $rows .= '<td style="vertical-align: center; border: 1px solid black;"></td>';
                $rows .= '</tr>';
                foreach ($v['detail'] as $key1 => $c) {
                    $rows .= '<tr>';
                    $rows .= '<td style="vertical-align: center;border: 1px solid black; text-align: right; width: 60px;">' . ($index + 1) . '.'. ($key + 1) . '.' . ($key1 + 1) . '</td>';
                    $rows .= '<td style="vertical-align: center; border: 1px solid black;text-align: left;width: 150px;">' . Carbon::parse($c['updated_at'])->format('d/m/Y') . '</td>';
                    $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;text-align: left;" >' .$c['vehicle_payload_name'] . '</td>';
                    $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;text-align: left;" >' .$c['vehicle_category_name'] . '</td>';
                    $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;text-align: left;" >' .$c['real_car'] . '</td>';
                    $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;text-align: left;width:200px;" >' .$c['name'] . '</td>';
                    $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;text-align: right;width: 150px;" >' .$c['total_freight'] . '</td>';
                    $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;text-align: left;" >' .$c['warehouse_export_code'] . '</td>';
                    $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;text-align: left;" >' .$c['contract_code'] . '</td>';
                    $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;text-align: left;width:150px" >' .$c['code'] . '</td>';
                    $rows .= '</tr>';
                }
            }
        }

        $detail_tr = '<tr>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: left" colspan="6"><b>Tổng cộng</b></th>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: right"><b>' . $total['summary_total_freight'] . '</b></th>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"></th>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"></th>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"></th>
        </tr>';
        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align:center;border: 1px solid black; width: 70px;text-align: center"><b>STT</b></td>
                    <td style="vertical-align:center;border: 1px solid black;word-wrap: break-word;text-align: center"><b>Thời gian</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Tải trọng tính cước</b></td>
                    <td style="vertical-align:center;border: 1px solid black; text-align: center; word-wrap: break-word;"><b>Dòng xe tính cước</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center;width: 120px;"><b>Xe chạy thực tế</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Tuyến đường</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Cước vận chuyển</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center;width:120px"><b>Yêu cầu xuất hàng</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center;width:120px"><b>Hợp đồng</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Số chuyến xe</b></td>
                </tr>' . $detail_tr . '
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';
        return $table;
    }

    private function basic($data, $total) {
        $rows = '';
        foreach ($data as $index => $d) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center;border: 1px solid black; text-align: right; width: 60px"><b>' . ($index + 1) . '</b></td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black;text-align: left;" colspan="5"><b>' . str_replace('&', ' &amp; ', $d['name']) . '</b></td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;text-align: right;width: 150px;" ><b>' .$d['total_freight'] . '</b></td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black;"></td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black;"></td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black;"></td>';
            $rows .= '</tr>';
            foreach ($d['sub'] as $key => $v) {
                $rows .= '<tr>';
                $rows .= '<td style="vertical-align: center;border: 1px solid black; text-align: right; width: 60px;color: blue;"><b>' . ($index + 1) . '.'. ($key + 1) .'</b></td>';
                $rows .= '<td style="vertical-align: center; border: 1px solid black;text-align: left;color: blue;" colspan="5"><b>' . str_replace('&', ' &amp; ', $v['e_name']) . '</b></td>';
                $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;text-align: right;width: 100px;color: blue;" ><b>' .$v['total_freight'] . '</b></td>';
                $rows .= '<td style="vertical-align: center; border: 1px solid black;"></td>';
                $rows .= '<td style="vertical-align: center; border: 1px solid black;"></td>';
                $rows .= '<td style="vertical-align: center; border: 1px solid black;"></td>';
                $rows .= '</tr>';
            }
        }

        $detail_tr = '<tr>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: left" colspan="6"><b>Tổng cộng</b></th>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: right"><b>' . $total['summary_total_freight'] . '</b></th>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"></th>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"></th>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"></th>
        </tr>';
        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align:center;border: 1px solid black; width: 70px;text-align: center"><b>STT</b></td>
                    <td style="vertical-align:center;border: 1px solid black;word-wrap: break-word;text-align: center"><b>Thời gian</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Tải trọng tính cước</b></td>
                    <td style="vertical-align:center;border: 1px solid black; text-align: center; word-wrap: break-word;"><b>Dòng xe tính cước</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center;width: 120px;"><b>Xe chạy thực tế</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Tuyến đường</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Cước vận chuyển</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center;width:120px"><b>Yêu cầu xuất hàng</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center;width:120px"><b>Hợp đồng</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Số chuyến xe</b></td>
                </tr>' . $detail_tr . '
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';
        return $table;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $lastRow = $event->getSheet()->getHighestRow();
                $column = 'G';
                // Duyệt qua từng ô trong khoảng H4 đến J(n)
                for ($row = 6; $row <= $lastRow; $row++) {
                    $cellValue = $event->getSheet()->getCell($column . $row)->getValue();
                    $formatCode = ($cellValue != 0) ? '###,###,###' : '0';
                    $event->getSheet()->getStyle($column . $row)
                        ->getNumberFormat()
                        ->setFormatCode($formatCode);
                }
            }
        ];
    }
}

<?php

namespace App\ExcelExports;

use App\Model\Warehouse\Warehouse;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;
use Maatwebsite\Excel\Sheet;
use PhpOffice\PhpSpreadsheet\Style\Font;

class StockLocationProductExcel implements FromView, WithEvents
{
    use Exportable;

    protected $detail;
    protected $basic;
    protected $data;
    protected $filter;
    protected $user;
    protected $h = 8;
    protected $hb = 7;
    protected $ah = [];
    protected $ahb = [];

    public function forData($data, $filter, $user)
    {
        $this->data = $data;
        $this->filter = $filter;
        $this->user = $user;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $filter = $this->filter;
        $user = $this->user;
        $warehouse = Warehouse::find($filter['filter']['warehouses']);
        $to_date = $filter['to_date'] ? Carbon::parse($filter['to_date'])->format('d/m/Y') : '';
        $warehouses = $warehouse->code . ' - '. $warehouse->name;

        if ($this->filter['template_id'] == 1) {
            $detail = $this->detail;
        } else {
            $detail = $this->basic;
        }
        return view('warehouse.warehouse_reports.exports.stock_card_location_report',
            compact('data', 'warehouses', 'filter', 'to_date', 'detail', 'user'));
    }

    private function detail($data, $filter) {
        $rows = '';
        $sum_qty = collect($data->toArray())->sum('qty_total_c') ?? 0;
        foreach ($data as $index => $product) {
            $rowspan = count($product->companies) + 1;
            $this->ah[] = $this->h;
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center;border: 1px solid black; text-align: center; width: 60px" rowspan="' . $rowspan . '">' . ($index + 1) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black;" rowspan="' . $rowspan . '">' . str_replace('&', ' &amp; ', $product['house_name_code']) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word" rowspan="' . $rowspan . '">' . str_replace('&', ' &amp; ', $product['code']) . '</td>';
            $rows .= '<td colspan="10" style="border: none; padding: 0 !important;"></td>';
            $rows .= '</tr>';
            foreach ($product->companies as $key => $c) {
                $rows .= '<tr>';
                if ($c['id']) {
                    $rows .= '<td style="border:1px solid black; vertical-align: center;width: 220px; word-wrap: break-word" rowspan="' . $c['rowpans_company'] . '">' . str_replace('&', ' &amp; ', $c['product_name']) . '</td>';
                    $rows .= '<td style="border:1px solid black; vertical-align: center; word-wrap: break-word; width: 100px;" rowspan="' . $c['rowpans_company'] . '">' . str_replace('&', ' &amp; ', $c['model']) . '</td>';
                    $rows .= '<td style="border:1px solid black; vertical-align: center; word-wrap: break-word; width: 100px;" rowspan="' . $c['rowpans_company'] . '">' . str_replace('&', ' &amp; ', $c['product_code']) . '</td>';
                    $rows .= '<td style="border:1px solid black; vertical-align: center; word-wrap: break-word" rowspan="' . $c['rowpans_company'] . '">' . str_replace('&', ' &amp; ', $c['brand']) . '</td>';
                    $units = $c['units'][0]['name'];
                    if ($c['units'][0]['unit_coefficient'] != 1) {
                        $units .= ' (x' . $c['units'][0]['unit_coefficient'] . ')';
                    }
                    $rows .= '<td style="vertical-align: center; border: 1px solid black;" rowspan="' . $c['rowpans_company'] . '">' . str_replace('&', ' &amp; ', $units) . '</td>';
                }
                if ($key == 0) {
                    $rows .= '<td style="vertical-align: center; border: 1px solid black;text-align: right;" rowspan="' . ($rowspan - 1) . '">' . $product['qty_total_c'] . '</td>';
                }
                if ($c['code']) {
                    $rows .= '<td style="border:1px solid black;vertical-align: center;" rowspan="' . $c['rowpans_position'] . '">' . str_replace('&', ' &amp; ', $c['code']) . '</td>';
                }

                $rows .= '<td style="border:1px solid black;vertical-align: center;width: 150px;word-wrap: break-word;" rowspan="1">' . str_replace('&', ' &amp; ', $c['lot_code']) . '</td>';
                $rows .= '<td style="border:1px solid black;text-align: right; width: 150px;" rowspan="1">' . $c['qty_after'] . '</td>';
                if ($c['code']) {
                    $rows .= '<td style="border:1px solid black; width: 150px;" rowspan="' . $c['rowpans_position'] . '">' . $c['qty_after_c'] . '</td>';
                }
                $rows .= '</tr>';
                $this->h++;
            }
            $this->h++;
        }
        $rows .= '<tr><td colspan="8" style="border:1px solid black;vertical-align: center;text-align: center"><b>Tổng cộng</b></td><td style="border:1px solid black;vertical-align: center;text-align: right; width: 100px;">'. $sum_qty .'</td></tr>';

        $detail = '<td style="text-align: center; border: 1px solid black;" colspan="4"><b>Chi tiết tồn theo từng công ty</b></td>';
        $detail_tr = '<tr>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Công ty</b></th>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Lô</b></th>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>SL</b></th>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Cộng</b></th>
        </tr>';
        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td rowspan="2" style="vertical-align:center;border: 1px solid black; width: 70px;text-align: center"><b>STT</b></td>
                    <td rowspan="2" style="vertical-align:center;border: 1px solid black;word-wrap: break-word;text-align: center"><b>Nhà Kho</b></td>
                    <td rowspan="2" style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Vị trí</b></td>
                    <td rowspan="2" style="vertical-align:center;border: 1px solid black; text-align: center; width: 220px; word-wrap: break-word;"><b>Tên hàng hóa</b></td>
                    <td rowspan="2" style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Model</b></td>
                    <td rowspan="2" style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Mã hàng</b></td>
                    <td rowspan="2" style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Thương hiệu</b></td>
                    <td rowspan="2" style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>ĐVT</b></td>
                    <td rowspan="2" style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>SL tồn</b></td>
                    ' . $detail . '
                </tr>' . $detail_tr . '
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';
        return $table;
    }

    private function basic($data, $filter) {
        $rows = '';
        $sum_qty = collect($data->toArray())->sum('qty_total_c') ?? 0;
        foreach ($data as $index => $product) {
            $rowspan = count($product->companies) + 1;
            $this->ahb[] = $this->hb;
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center;border: 1px solid black;text-align: center; width: 60px" rowspan="' . $rowspan . '">' . ($index + 1) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black;" rowspan="' . $rowspan . '">' . str_replace('&', ' &amp; ', $product['house_name_code']) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word" rowspan="' . $rowspan . '">' . str_replace('&', ' &amp; ', $product['code']) . '</td>';
            $rows .= '<td colspan="6" style="border: none; padding: 0 !important;"></td>';
            $rows .= '</tr>';
            foreach ($product->companies as $key => $c) {
                $rows .= '<tr>';
                if ($c['id']) {
                    $rows .= '<td style="border:1px solid black; vertical-align: center;width: 220px; word-wrap: break-word" rowspan="' . $c['rowpans_company'] . '">' . str_replace('&', ' &amp; ', $c['product_name']) . '</td>';
                    $rows .= '<td style="border:1px solid black; vertical-align: center; word-wrap: break-word; width: 100px;" rowspan="' . $c['rowpans_company'] . '">' . str_replace('&', ' &amp; ', $c['model']) . '</td>';
                    $rows .= '<td style="border:1px solid black; vertical-align: center; word-wrap: break-word;width: 100px;" rowspan="' . $c['rowpans_company'] . '">' . str_replace('&', ' &amp; ', $c['product_code']) . '</td>';
                    $rows .= '<td style="border:1px solid black; vertical-align: center; word-wrap: break-word" rowspan="' . $c['rowpans_company'] . '">' . str_replace('&', ' &amp; ', $c['brand']) . '</td>';
                    $units = $c['units'][0]['name'];
                    if ($c['units'][0]['unit_coefficient'] != 1) {
                        $units .= ' (x' . $c['units'][0]['unit_coefficient'] . ')';
                    }
                    $rows .= '<td style="vertical-align: center; border: 1px solid black;" rowspan="' . $c['rowpans_company'] . '">' . str_replace('&', ' &amp; ', $units) . '</td>';
                }
                if ($key == 0) {
                    $rows .= '<td style="vertical-align: center; border: 1px solid black;width: 150px; text-align: right;" rowspan="' . ($rowspan - 1) . '">' . $product['qty_total_c'] . '</td>';
                }
                $this->hb++;
                $rows .= '</tr>';
            }
            $this->hb++;
        }
        $rows .= '<tr><td colspan="8" style="border:1px solid black;vertical-align: center;text-align: center"><b>Tổng cộng</b></td><td style="border:1px solid black;vertical-align: center;text-align: right; width: 100px;">'. $sum_qty .'</td></tr>';
        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align:center;border: 1px solid black; width: 70px;text-align: center"><b>STT</b></td>
                    <td style="vertical-align:center;border: 1px solid black;word-wrap: break-word;text-align: center"><b>Nhà Kho</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Vị trí</b></td>
                    <td style="vertical-align:center;border: 1px solid black; text-align: center; width: 220px; word-wrap: break-word;"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Model</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Mã hàng</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>Thương hiệu</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>ĐVT</b></td>
                    <td style="vertical-align:center;border: 1px solid black; word-wrap: break-word;text-align: center"><b>SL tồn</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';
        return $table;
    }

    public function registerEvents(): array
    {
        if ($this->filter['template_id'] == 1) {
            $this->detail = $this->detail($this->data, $this->filter);
            return [
                BeforeSheet::class => function (BeforeSheet $event) {
                    // Lấy sheet hiện tại
                    $sheet = $event->sheet;
                    // Đặt chiều cao của dòng H7:L7 thành 0
                    // Set the row heights to 0
                    $rows = $this->ah;
                    foreach ($rows as $row) {
                        $sheet->getDelegate()->getRowDimension($row)->setRowHeight(0);
                    }
                    // $event->sheet->getDelegate()
                    //         ->getStyle('A1:Z999')
                    //         ->getFont()
                    //         ->setName('Times New Roman');
                    // $sheet->setHeight('H7:L7', 0);
                },
                AfterSheet::class => function (AfterSheet $event) {
                    $lastRow = $event->getSheet()->getHighestRow();
                    // $lastColumn = $event->getSheet()->getHighestColumn();
                    // Duyệt qua từng ô trong khoảng H4 đến J(n)
                    for ($row = 9; $row <= $lastRow; $row++) {
                        $cellValue = $event->getSheet()->getCell('I' . $row)->getValue();
                        $formatCode = ($cellValue != 0) ? '###,###,###' : '0';

                        $event->getSheet()->getStyle('I' . $row)
                            ->getNumberFormat()
                            ->setFormatCode($formatCode);
                        $cellValue = $event->getSheet()->getCell('L' . $row)->getValue();
                        $formatCode = ($cellValue != 0) ? '###,###,###' : '0';

                        $event->getSheet()->getStyle('L' . $row)
                            ->getNumberFormat()
                            ->setFormatCode($formatCode);
                        $cellValue = $event->getSheet()->getCell('M' . $row)->getValue();
                        $formatCode = ($cellValue != 0) ? '###,###,###' : '0';

                        $event->getSheet()->getStyle('M' . $row)
                            ->getNumberFormat()
                            ->setFormatCode($formatCode);
                    }
                }
            ];
        }
        $this->basic = $this->basic($this->data, $this->filter);
            return [
                BeforeSheet::class => function (BeforeSheet $event) {
                    // Lấy sheet hiện tại
                    $sheet = $event->sheet;
                    // Đặt chiều cao của dòng H7:L7 thành 0
                    // Set the row heights to 0
                    $rows = $this->ahb;
                    foreach ($rows as $row) {
                        $sheet->getDelegate()->getRowDimension($row)->setRowHeight(0);
                    }
                    // $sheet->setHeight('H7:L7', 0);
                    // $event->sheet->getDelegate()
                    //     ->getStyle('A1:Z999')
                    //     ->getFont()
                    //     ->setName('Times New Roman');
                },
                AfterSheet::class => function (AfterSheet $event) {
                    $lastRow = $event->getSheet()->getHighestRow();
                    // $lastColumn = $event->getSheet()->getHighestColumn();
                    // Duyệt qua từng ô trong khoảng H4 đến J(n)
                    for ($row = 8; $row <= $lastRow; $row++) {
                        $cellValue = $event->getSheet()->getCell('I' . $row)->getValue();
                        $formatCode = ($cellValue != 0) ? '###,###,###' : '0';
                        $event->getSheet()->getStyle('I' . $row)
                            ->getNumberFormat()
                            ->setFormatCode($formatCode);
                    }
                }
            ];
        return [];
    }
}

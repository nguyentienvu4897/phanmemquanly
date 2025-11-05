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

class StockCardDetailExcel implements FromView, WithEvents
{
    use Exportable;

    protected $detail;
    protected $h = 8;
    protected $ah = [];

    public function forData($data, $filter, $user = null)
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
        $warehouse = Warehouse::find($filter['warehouse_id']);
        $to_date = $filter['to_date'] ? Carbon::parse($filter['to_date'])->format('d/m/Y') : '';
        $warehouses = $warehouse->code . ' - '. $warehouse->name;
        if ($this->filter['template_id'] == 1) {
            $detail = $this->detail;
        } else {
            $detail = $this->basic($data, $filter);
        }
        return view('warehouse.warehouse_reports.exports.stock_card_detail_report',
            compact('data', 'warehouses', 'filter', 'to_date', 'detail', 'user'));
    }

    private function detail($data, $filter) {
        $columns = [
            'product_name' => 'Tên Hàng',
            'model' => 'Model',
            'product_code' => 'Mã Hàng',
            'brand' => 'Thương hiệu',
            'unit' => 'ĐVT',
            'total_stock_qty' => 'SL Tồn',
        ];
        $rows = '';
        foreach ($data as $index => $product) {
            $rowspan = count($product->companies) + 1;
            $this->ah[] = $this->h;
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center;border: 1px solid black; width: 60px; text-align: center" rowspan="' . $rowspan . '">' . ($index + 1) . '</td>';
            foreach ($filter['columns'] as $name) {
                if ($name == 'unit') {
                    $units = $product->units[0]->name;
                    if ($product->units[0]->unit_coefficient != 1) {
                        $units .= ' (x' . $product->units[0]->unit_coefficient . ')';
                    }
                    $rows .= '<td style="vertical-align: center; border: 1px solid black;" rowspan="' . $rowspan . '">' . str_replace('&', ' &amp; ', $units) . '</td>';
                } elseif ($name == 'total_stock_qty') {
                    $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word" rowspan="' . $rowspan . '">' . str_replace('&', ' &amp; ', $product[$name]) . '</td>';
                } else {
                    $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 220px; word-wrap: break-word" rowspan="' . $rowspan . '">' . str_replace('&', ' &amp; ', $product[$name]) . '</td>';
                }
            }
            $rows .= '<td colspan="5" style="border: none; padding: 0 !important;"></td>';
            $rows .= '</tr>';
            foreach ($product->companies as $c) {
                $rows .= '<tr>';
                if ($c['code']) {
                    $rows .= '<td style="border:1px solid black; vertical-align: center;" rowspan="' . $c['rowpans_company'] . '">' . str_replace('&', ' &amp; ', $c['code']) . '</td>';
                }
                if ($c['position_code']) {
                    $rows .= '<td style="border:1px solid black; width: 100px;word-wrap: break-word; vertical-align: center;" rowspan="' . $c['rowpans_position'] . '">' . str_replace('&', ' &amp; ', $c['position_code']) . '</td>';
                }

                $rows .= '<td style="border:1px solid black;word-wrap: break-word; width: 100px; vertical-align: center;" rowspan="1">' . str_replace('&', ' &amp; ', $c['lot_code']) . '</td>';
                $rows .= '<td style="border:1px solid black;word-wrap: break-word; width: 100px; vertical-align: center;" rowspan="1">' . str_replace('&', ' &amp; ', $c['qty_after']) . '</td>';
                if ($c['code']) {
                    $rows .= '<td style="border:1px solid black;word-wrap: break-word;width: 100px; vertical-align: center;" rowspan="' . $c['rowpans_company'] . '">' . str_replace('&', ' &amp; ', $c['qty_companies']) . '</td>';
                }
                $rows .= '</tr>';
                $this->h++;
            }
            $this->h++;
        }
        $column_table = '';
        $detail = '<td style="text-align: center; border: 1px solid black;" colspan="5"><b>Chi tiết</b></td>';
        $detail_tr = '<tr>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Công ty</b></th>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Lô</b></th>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Vị trí</b></th>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>SL</b></th>
            <th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Cộng</b></th>
        </tr>';
        foreach ($filter['columns'] as $name) {
            $column_table .=  '<td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>' .  $columns[$name] . '</b></td>';
        }
        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td rowspan="2" style="vertical-align:center;border: 1px solid black; ;text-align: center"><b>STT</b></td>
                    ' . $column_table . $detail . '
                </tr>' . $detail_tr . '
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';
        return $table;
    }

    private function basic($data, $filter) {
        $columns = [
            'product_name' => 'Tên Hàng',
            'model' => 'Model',
            'product_code' => 'Mã Hàng',
            'brand' => 'Thương hiệu',
            'unit' => 'ĐVT',
            'total_stock_qty' => 'SL Tồn',
        ];
        $rows = '';
        foreach ($data as $index => $product) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center;border: 1px solid black; width: 60px;text-align: center">' . ($index + 1) . '</td>';
            foreach ($filter['columns'] as $name) {
                if ($name == 'unit') {
                    $units = $product->units[0]->name;
                    if ($product->units[0]->unit_coefficient != 1) {
                        $units .= ' (x' . $product->units[0]->unit_coefficient . ')';
                    }
                    $rows .= '<td style="vertical-align: center; border: 1px solid black;">' . str_replace('&', ' &amp; ', $units) . '</td>';
                } elseif ($name == 'total_stock_qty') {
                    $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word; width: 100px;">' . str_replace('&', ' &amp; ', $product[$name]) . '</td>';
                } else {
                    $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 220px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product[$name]) . '</td>';
                }
            }
            $rows .= '</tr>';
        }
        $column_table = '';
        foreach ($filter['columns'] as $name) {
            $column_table .=  '<td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>' .  $columns[$name] . '</b></td>';
        }
        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align:center;border: 1px solid black;text-align: center"><b>STT</b></td>
                    ' . $column_table . '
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
                    $lastColumn = 'L';
                    // Duyệt qua từng ô trong khoảng H4 đến J(n)
                    for ($row = 8; $row <= $lastRow; $row++) {
                        $cellValue = $event->getSheet()->getCell('G' . $row)->getValue();
                        $formatCode = ($cellValue != 0) ? '###,###,###' : '0';
                        $event->getSheet()->getStyle('G' . $row)
                            ->getNumberFormat()
                            ->setFormatCode($formatCode);
                        $cellValue = $event->getSheet()->getCell('K' . $row)->getValue();
                        $formatCode = ($cellValue != 0) ? '###,###,###' : '0';
                        $event->getSheet()->getStyle('K' . $row)
                            ->getNumberFormat()
                            ->setFormatCode($formatCode);
                        $cellValue = $event->getSheet()->getCell('L' . $row)->getValue();
                        $formatCode = ($cellValue != 0) ? '###,###,###' : '0';
                        $event->getSheet()->getStyle('L' . $row)
                            ->getNumberFormat()
                            ->setFormatCode($formatCode);
                    }
                }
            ];
        }
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $lastRow = $event->getSheet()->getHighestRow();
                // $lastColumn = $event->getSheet()->getHighestColumn();
                $lastColumn = 'L';
                // Duyệt qua từng ô trong khoảng H4 đến J(n)
                for ($row = 8; $row <= $lastRow; $row++) {
                    $cellValue = $event->getSheet()->getCell('G' . $row)->getValue();
                    $formatCode = ($cellValue != 0) ? '###,###,###' : '0';
                    $event->getSheet()->getStyle('G' . $row)
                        ->getNumberFormat()
                        ->setFormatCode($formatCode);
                }
            }
        ];
    }
}

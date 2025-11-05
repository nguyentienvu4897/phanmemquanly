<?php

namespace App\ExcelExports;

use App\Model\Common\Company;
use App\Model\Warehouse\Warehouse;
use App\Model\Warehouse\AccountingWarehouse;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;
use Maatwebsite\Excel\Sheet;

class StockWareshouseProductExcel implements FromView, WithEvents
{
    use Exportable;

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
        $warehouse = Warehouse::whereIn('id', $filter['filter']['warehouses'])->get();
        $warehouses_ary = [];
        foreach ($warehouse as $w) {
            $warehouses_ary[] = $w->code . ' - '. $w->name;
        }
        $to_date = $filter['to_date'] ? Carbon::parse($filter['to_date'])->format('d/m/Y') : '';
        $warehouses = implode(',', $warehouses_ary);
        if ($filter['template_id'] == 1) {
            $detail = $this->detail($data, $filter, $warehouse);
        } else {
            $detail = $this->basic($data, $filter, $warehouse);
        }
        return view('warehouse.warehouse_reports.exports.stock_wareshouse_product_report',
            compact('data', 'warehouses', 'filter', 'to_date', 'detail', 'user'));
    }

    private function detail($data, $filter, $warehouse) {
        $rows = '';
        foreach ($data as $index => $product) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center;border: 1px solid black; width: 60px; text-align: center">' . ($index + 1) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 220px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product['product_name']) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 180px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product['model']) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 180px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product['product_code']) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 130px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product['brand']) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 130px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product['manufacture']) . '</td>';
            $units = $product->units[0]->name;
            if ($product->units[0]->unit_coefficient != 1) {
                $units .= ' (x' . $product->units[0]->unit_coefficient . ')';
            }
            $rows .= '<td style="vertical-align: center; border: 1px solid black;">' . str_replace('&', ' &amp; ', $units) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;text-align: right; width: 100px;">' . str_replace('&', ' &amp; ', $product['qty_total_c']) . '</td>';

            foreach ($warehouse as $c) {
                $qty = ($product['warehouse_' . $c->id] != 0) ? str_replace('&', ' &amp; ', $product['warehouse_' . $c->id]) : '-';
                $rows .= '<td style="vertical-align: center; border: 1px solid black;text-align: right;word-wrap: break-word; width: 100px;">' . $qty . '</td>';
            }
            $rows .= '</tr>';
        }
        $detail_tr = '';
        $detail = '<td style="text-align: center; border: 1px solid black;" colspan="' . count($warehouse) . '"><b>Chi tiết</b></td>';
        $detail_tr .= '<tr>';
        foreach ($warehouse as $c) {
            $detail_tr .= '<th style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>' . $c->code . '</b></th>';
        }
        $detail_tr .= '</tr>';
        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td rowspan="2" style="vertical-align:center;border: 1px solid black;text-align: center"><b>STT</b></td>
                    <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Tên hàng hóa</b></td>
                    <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Model</b></td>
                    <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Mã hàng</b></td>
                    <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Thương hiệu</b></td>
                    <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Hãng sản xuất</b></td>
                    <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>ĐVT</b></td>
                    <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>SL tồn</b></td>
                    ' . $detail . '
                </tr>' . $detail_tr . '
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';
        return $table;
    }

    private function basic($data, $filter, $warehouse) {
        $rows = '';
        foreach ($data as $index => $product) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center;border: 1px solid black; width: 60px; text-align: center">' . ($index + 1) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 220px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product['product_name']) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 180px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product['model']) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 180px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product['product_code']) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 130px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product['brand']) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 130px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product['manufacture']) . '</td>';
            $units = $product->units[0]->name;
            if ($product->units[0]->unit_coefficient != 1) {
                $units .= ' (x' . $product->units[0]->unit_coefficient . ')';
            }
            $rows .= '<td style="vertical-align: center; border: 1px solid black;">' . str_replace('&', ' &amp; ', $units) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;text-align: right; width: 100px;">' . str_replace('&', ' &amp; ', $product['qty_total_c']) . '</td>';
            $rows .= '</tr>';
        }
        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align:center;border: 1px solid black; ;text-align: center"><b>STT</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Model</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Mã hàng</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Thương hiệu</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Hãng sản xuất</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>ĐVT</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>SL tồn</b></td>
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
        return [
            AfterSheet::class => function (AfterSheet $event) {
                if ($this->filter['template_id'] == 1) {
                    $lastRow = $event->getSheet()->getHighestRow();
                    // $lastColumn = $event->getSheet()->getHighestColumn();
                    $lastColumn = 'L';
                    // Duyệt qua từng ô trong khoảng H4 đến J(n)
                    for ($row = 8; $row <= $lastRow; $row++) {
                        for ($column = 'G'; $column <= $lastColumn; $column++) {
                            $cellValue = $event->getSheet()->getCell($column . $row)->getValue();
                            $formatCode = ($cellValue != 0) ? '###,###,###' : '0';

                            $event->getSheet()->getStyle($column . $row)
                                ->getNumberFormat()
                                ->setFormatCode($formatCode);
                        }
                    }
                } else {
                    $lastRow = $event->getSheet()->getHighestRow();
                    // $lastColumn = $event->getSheet()->getHighestColumn();
                    $lastColumn = 'G';
                    // Duyệt qua từng ô trong khoảng H4 đến J(n)
                    for ($row = 7; $row <= $lastRow; $row++) {
                        for ($column = 'F'; $column <= $lastColumn; $column++) {
                            $cellValue = $event->getSheet()->getCell($column . $row)->getValue();
                            $formatCode = ($cellValue != 0) ? '###,###,###' : '0';

                            $event->getSheet()->getStyle($column . $row)
                                ->getNumberFormat()
                                ->setFormatCode($formatCode);
                        }
                    }
                }
            }
        ];
    }
}

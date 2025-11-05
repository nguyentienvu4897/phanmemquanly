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

class AccountingWarehouseProductExcel implements FromView, WithEvents
{
    use Exportable;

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
        $warehouse = AccountingWarehouse::whereIn('id', $filter['accounting_warehouses'])->get();
        $warehouses_ary = [];
        foreach ($warehouse as $w) {
            $warehouses_ary[] = $w->code . ' - '. $w->name;
        }
        $to_date = $filter['to_date'] ? Carbon::parse($filter['to_date'])->format('d/m/Y') : '';
        $warehouses = implode(',', $warehouses_ary);
        if ($filter['template_id'] == 1) {
            $detail = $this->detail($data);
        } else {
            $detail = $this->basic($data);
        }
        return view('warehouse.warehouse_reports.exports.accounting_warehouse_product_report',
            compact('data', 'warehouses', 'filter', 'to_date', 'detail', 'user'));
    }

    private function detail($data) {
        $rows = '';
        foreach ($data as $index => $product) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center;border: 1px solid black; width: 60px;text-align: center">' . ($index + 1) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 220px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product['product_name']) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 180px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product['model']) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 180px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product['product_code']) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 130px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product['brand']) . '</td>';
            $units = $product->units[0]->name;
            if ($product->units[0]->unit_coefficient != 1) {
                $units .= ' (x' . $product->units[0]->unit_coefficient . ')';
            }
            $rows .= '<td style="vertical-align: center; border: 1px solid black;">' . str_replace('&', ' &amp; ', $units) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;text-align: right; width: 100px;">' . str_replace('&', ' &amp; ', $product['total_qty']) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;text-align: right; width: 100px;">' . str_replace('&', ' &amp; ', $product['value_after']) . '</td>';
            $rows .= '</tr>';
        }
        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align:center;border: 1px solid black;text-align: center"><b>STT</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Model</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Mã hàng</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Thương hiệu</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>ĐVT</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>SL tồn</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Giá trị tồn</b></td>
                </tr>
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';
        return $table;
    }

    private function basic($data) {
        $rows = '';
        foreach ($data as $index => $product) {
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center;border: 1px solid black; width: 60px;text-align: center">' . ($index + 1) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 220px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product['product_name']) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 180px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product['product_code']) . '</td>';
            $units = $product->units[0]->name;
            if ($product->units[0]->unit_coefficient != 1) {
                $units .= ' (x' . $product->units[0]->unit_coefficient . ')';
            }
            $rows .= '<td style="vertical-align: center; border: 1px solid black;">' . str_replace('&', ' &amp; ', $units) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;text-align: right">' . str_replace('&', ' &amp; ', $product['total_qty']) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word;text-align: right; width: 100px;">' . str_replace('&', ' &amp; ', $product['value_after']) . '</td>';
            $rows .= '</tr>';
        }
        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align:center;border: 1px solid black; ;text-align: center"><b>STT</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Mã hàng</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>ĐVT</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>SL tồn</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Giá trị tồn</b></td>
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
                    //$lastColumn = $event->getSheet()->getHighestColumn();
                    $lastColumn = 'H';
                    // Duyệt qua từng ô trong khoảng H4 đến J(n)
                    for ($row = 7; $row <= $lastRow; $row++) {
                        for ($column = 'G'; $column <= $lastColumn; $column++) {
                            $cellValue = $event->getSheet()->getCell($column . $row)->getValue();
                            if ($cellValue !== '') {
                                $formatCode = ($cellValue != 0) ? '###,###,###' : '0';

                                $event->getSheet()->getStyle($column . $row)
                                    ->getNumberFormat()
                                    ->setFormatCode($formatCode);
                            }
                        }
                    }
                } else {
                    $lastRow = $event->getSheet()->getHighestRow();
                    //$lastColumn = $event->getSheet()->getHighestColumn();
                    $lastColumn = 'F';
                    // Duyệt qua từng ô trong khoảng H4 đến J(n)
                    for ($row = 7; $row <= $lastRow; $row++) {
                        for ($column = 'E'; $column <= $lastColumn; $column++) {
                            $cellValue = $event->getSheet()->getCell($column . $row)->getValue();
                            if ($cellValue !== '') {
                                $formatCode = ($cellValue != 0) ? '###,###,###' : '0';

                                $event->getSheet()->getStyle($column . $row)
                                    ->getNumberFormat()
                                    ->setFormatCode($formatCode);
                            }
                        }
                    }
                }
            }
        ];
    }
}

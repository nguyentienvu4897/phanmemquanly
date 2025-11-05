<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use App\Model\Warehouse\AccountingWarehouse;

class AccountingMultiWarehouseReport implements FromView, WithEvents
{
    use Exportable;

    protected $product_start = 10;

    public function forData($data, $summary, $filter, $user) {
        // $this->warehouses = [];
        // foreach($filter['warehouses'] as $w) {
        //     $this->warehouses[$w->id] = $w->code." - ".$w->name;
        // }
        // // $this->products = $data;
        // // for ($i = 0; $i < count($this->products); $i++) {
        // //     $sum_qty = 0;
        // //     $sum_value = 0;
        // //     foreach($filter['warehouses'] as $w) {
        // //         $sum_qty += $this->products[$i]['warehouse_'.$w->id];
        // //         $sum_value += $this->products[$i]['warehouse_value_'.$w->id];
        // //     }
        // //     $this->products[$i]['total_qty'] = $sum_qty;
        // //     $this->products[$i]['total_value'] = $sum_value;
        // // }
        $this->data = $data;
        $this->summary = $summary;
        $this->filter = $filter;
        $this->user = $user;
        return $this;
    }

    public function view(): View
    {
        // $products = $this->products;
        // $warehouses = $this->warehouses;
        // $colspan = count($this->filter['warehouses']) * 2 + 8;
        $data = $this->data;
        $filter = $this->filter;
        $summary = $this->summary;
        $user = $this->user;
        $warehouse = AccountingWarehouse::whereIn('id', $filter['accounting_warehouses'])->get();
        $warehouses_ary = [];
        foreach ($warehouse as $w) {
            $warehouses_ary[] = $w->code . ' - '. $w->name;
        }
        $to_date = $filter['to_date'] ? Carbon::parse($filter['to_date'])->format('d/m/Y') : '';
        $warehouses = implode(',', $warehouses_ary);
        if ($filter['template_id'] == 1) {
            $detail = $this->detail($data, $filter, $warehouse, $summary);
        } else {
            $detail = $this->basic($data, $filter, $warehouse, $summary);
        }
        return view('warehouse.warehouse_reports.exports.accounting_multi_warehouse_report', compact('data', 'warehouses', 'filter', 'to_date', 'detail', 'user'));
    }

    private function detail($data, $filter, $warehouse, $summary) {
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

            $total_qty = 0;
            $total_val = 0;
            foreach ($warehouse as $c) {
                $qty = 'warehouse_' . $c->id;
                $value = 'warehouse_value_' . $c->id;
                $sum_qty = $product[$qty];
                $sum_value = $product[$value];
                $total_qty += $sum_qty;
                $total_val += $sum_value;
                $rows .= '<td style="vertical-align: center; text-align: right; border: 1px solid black;" >' . $sum_qty . '</td><td style="vertical-align: center;text-align: right; border: 1px solid black;" >' . $sum_value . '</td>';
            }
            $rows .= '<td style="vertical-align: center; text-align: right; border: 1px solid black;" >' . $total_qty . '</td><td style="vertical-align: center; text-align: right; border: 1px solid black;" >' . $total_val . '</td>';
            $rows .= '</tr>';
        }
        $detail_tr = '';
        $detail_tr_total = '';
        $detail = '';
        foreach ($warehouse as $c) {
            $detail .= '<td style="vertical-align: center; text-align: center; border: 1px solid black;" colspan="2"><b>' . $c->code . '</b></td>';
        }
        $detail .= '<td style="vertical-align: center; text-align: center; border: 1px solid black;" colspan="2"><b>Tổng cộng</b></td>';
        $detail_tr .= '<tr>';
        foreach ($warehouse as $c) {
            $detail_tr .= '<td style="vertical-align: center; text-align: center; border: 1px solid black;" ><b>Số lượng</b></td><td style="text-align: center; border: 1px solid black;" ><b>Giá trị</b></td>';
        }
        $detail_tr .= '<td style="vertical-align: center; text-align: center; border: 1px solid black;" ><b>Số lượng</b></td><td style="vertical-align: center; text-align: center; border: 1px solid black;" ><b>Giá trị</b></td>';
        $detail_tr .= '</tr>';

        $detail_tr_total .= '<tr><td style="text-align: center; border: 1px solid black;" colspan="6"><b>Tổng cộng</b></td>';
        $total_qty = 0;
        $total_val = 0;
        foreach ($warehouse as $c) {
            $qty = 'warehouse_' . $c->id;
            $value = 'warehouse_value_' . $c->id;
            $sum_qty = $summary[$qty];
            $sum_value = $summary[$value];
            $total_qty += $sum_qty;
            $total_val += $sum_value;
            $detail_tr_total .= '<td style="vertical-align: center; text-align: right; border: 1px solid black;" ><b>' . $sum_qty . '</b></td><td style="vertical-align: center; text-align: right; border: 1px solid black;" ><b>' . $sum_value . '</b></td>';
        }
        $detail_tr_total .= '<td style="vertical-align: center; text-align: right; border: 1px solid black;" ><b>' . $total_qty . '</b></td><td style="vertical-align: center; text-align: right; border: 1px solid black;" ><b>' . $total_val . '</b></td>';
        $detail_tr_total .= "</tr>";

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td rowspan="2" style="vertical-align:center;border: 1px solid black; ;text-align: center"><b>STT</b></td>
                    <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Tên hàng hóa</b></td>
                    <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Model</b></td>
                    <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Mã hàng</b></td>
                    <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Thương hiệu</b></td>
                    <td rowspan="2" style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>ĐVT</b></td>
                    ' . $detail . '
                </tr>' . $detail_tr . $detail_tr_total . '
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';
        return $table;
    }

    private function basic($data, $filter, $warehouse, $summary) {
        $rows = '';
        foreach ($data as $index => $product) {
            $rows .= '<tr>';
            $rows .= '<td style="text-align: center; vertical-align: center;border: 1px solid black; width: 60px">' . ($index + 1) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 220px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product['product_name']) . '</td>';
            $rows .= '<td style="vertical-align: center; border: 1px solid black; width: 180px; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product['product_code']) . '</td>';
            $units = $product->units[0]->name;
            if ($product->units[0]->unit_coefficient != 1) {
                $units .= ' (x' . $product->units[0]->unit_coefficient . ')';
            }
            $rows .= '<td style="vertical-align: center; border: 1px solid black;">' . str_replace('&', ' &amp; ', $units) . '</td>';

            $total_qty = 0;
            $total_val = 0;
            foreach ($warehouse as $c) {
                $qty = 'warehouse_' . $c->id;
                $value = 'warehouse_value_' . $c->id;
                $sum_qty = $product[$qty];
                $sum_value = $product[$value];
                $total_qty += $sum_qty;
                $total_val += $sum_value;
            }
            $rows .= '<td style="text-align: right; border: 1px solid black;" >' . $total_qty . '</td><td style="text-align: right; border: 1px solid black;" >' . $total_val . '</td>';
            $rows .= '</tr>';
        }

        $detail_tr_total = '';
        $detail_tr_total .= '<tr><td style="text-align: center; border: 1px solid black;" colspan="4"><b>Tổng cộng</b></td>';
        $total_qty = 0;
        $total_val = 0;
        foreach ($warehouse as $c) {
            $qty = 'warehouse_' . $c->id;
            $value = 'warehouse_value_' . $c->id;
            $sum_qty = $summary[$qty];
            $sum_value = $summary[$value];
            $total_qty += $sum_qty;
            $total_val += $sum_value;
        }
        $detail_tr_total .= '<td style="text-align: right; border: 1px solid black;" ><b>' . $total_qty . '</b></td><td style="text-align: right; border: 1px solid black;" ><b>' . $total_val . '</b></td>';
        $detail_tr_total .= "</tr>";

        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align:center;border: 1px solid black; ;text-align: center"><b>STT</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Mã hàng</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>ĐVT</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>SL tồn</b></td>
                    <td style="vertical-align: center;border: 1px solid black; word-wrap: break-word; text-align: center"><b>Giá trị tồn</b></td>
                </tr>' . $detail_tr_total . '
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
                    $lastColumn = $event->getSheet()->getHighestColumn();
                    // $lastColumn = 'P';
                    // Duyệt qua từng ô trong khoảng H4 đến J(n)
                    for ($row = 8; $row <= $lastRow; $row++) {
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
                    // $lastColumn = $event->getSheet()->getHighestColumn();
                    $lastColumn = '';
                    // Duyệt qua từng ô trong khoảng H4 đến J(n)
                    for ($row = 7; $row <= $lastRow; $row++) {
                        $cellValue = $event->getSheet()->getCell('E' . $row)->getValue();
                        $formatCode = ($cellValue != 0) ? '###,###,###' : '0';

                        $event->getSheet()->getStyle('E' . $row)
                            ->getNumberFormat()
                            ->setFormatCode($formatCode);

                        $cellValue = $event->getSheet()->getCell('F' . $row)->getValue();
                        $formatCode = ($cellValue != 0) ? '###,###,###' : '0';

                        $event->getSheet()->getStyle('F' . $row)
                            ->getNumberFormat()
                            ->setFormatCode($formatCode);
                    }
                }
            }
        ];
    }
}

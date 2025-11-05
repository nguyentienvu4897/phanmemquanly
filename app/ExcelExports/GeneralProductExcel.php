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

use function Aws\filter;

class GeneralProductExcel implements FromView, WithEvents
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
        $warehouse = Warehouse::whereIn('id', $filter['filter']['warehouses'])->get();
        $warehouses_ary = [];
        foreach ($warehouse as $w) {
            $warehouses_ary[] = $w->code . ' - '. $w->name;
        }
        if (!empty($filter['acc_com_warehouses'])) {
            $acc_com_warehouses = $filter['acc_com_warehouses'];
        } else {
            $accounting_warehouses = AccountingWarehouse::getByWarehouseCompany($filter['filter']['warehouses']);
            $acc_com_warehouses = $accounting_warehouses ? collect($accounting_warehouses->toArray())->unique('id')->values()->pluck('id')->toArray() : [];
        }
        $companies = Company::whereIn('id', $acc_com_warehouses)->pluck('code', 'id')->toArray();
        $to_date = $filter['to_date'] ? Carbon::parse($filter['to_date'])->format('d/m/Y') : '';
        $warehouses = implode(',', $warehouses_ary);
        if ($filter['template_id'] == 1) {
            $detail = $this->detail($data, $filter, $companies);
        } else {
            $detail = $this->basic($data, $filter, $companies);
        }
        return view('warehouse.warehouse_reports.exports.stock_card_general_report',
            compact('data', 'warehouses', 'filter', 'to_date', 'detail', 'user'));
    }

    private function detail($data, $filter, $companies) {
        $rows = '';
        foreach ($data as $index => $product) {
            if (isset($filter['product_units'])) {
                $exist = array_filter($filter['product_units'], function ($val) use ($product) {
                    return $val['product_id'] == $product->id;
                });
                $exist = array_values($exist);
            }
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center;border: 1px solid black; text-align: center">' . ($index + 1) . '</td>';
            if (!empty($exist) && isset($exist[0]['unit'])) {
                $unit_id = $exist[0]['unit'];
                $unit = $product->units->where('unit_id', $unit_id)->first();
                foreach ($filter['columns'] as $name) {
                    if ($name == 'unit') {
                        $rows .= '<td style="vertical-align: center; border: 1px solid black;">' . str_replace('&', ' &amp; ', $unit->name) .' (x' . $unit->unit_coefficient . ')'. '</td>';
                    }
                    else if ($name == 'qty_total_c') {
                        $qty_total_c = round($product->qty_total_c / $unit->unit_coefficient, 2);
                        $rows .= '<td style="vertical-align: center; border: 1px solid black;">' . str_replace('&', ' &amp; ', $qty_total_c) . '</td>';
                    } else {
                        $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product[$name]) . '</td>';
                    }
                }
            } else {
                foreach ($filter['columns'] as $name) {
                    if ($name == 'unit') {
                        $unit = $product->units[0]->name;
                        if ($product->units[0]->unit_coefficient != 1) {
                            $unit .= ' (x' . $product->units[0]->unit_coefficient . ')';
                        }
                        $rows .= '<td style="vertical-align: center; border: 1px solid black;">' . str_replace('&', ' &amp; ', $unit) . '</td>';
                    } else {
                        $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product[$name]) . '</td>';
                    }
                }
            }
            foreach ($companies as $k => $c) {
                if (!empty($exist) && isset($exist[0]['unit'])) {
                    $unit = $product->units->firstWhere('unit_id', $exist[0]['unit']);
                    $qty = ($product['rent_' . $k] != 0) ? str_replace('&', ' &amp; ', round($product['rent_' . $k] / $unit->unit_coefficient, 2)) : '-';
                }
                else {
                    $qty = ($product['rent_' . $k] != 0) ? str_replace('&', ' &amp; ', $product['rent_' . $k]) : '-';
                }
                $rows .= '<td style="vertical-align: center; border: 1px solid black;text-align: right;word-wrap: break-word;">' . $qty . '</td>';
            }
            $rows .= '</tr>';
        }
        $detail_tr = '';
        $detail = '<td style="text-align: center; border: 1px solid black;" colspan="' . count($companies) . '"><b>Chi tiết</b></td>';
        $detail_tr .= '<tr>';
        foreach ($companies as $k => $c) {
            $detail_tr .= '<th style="vertical-align: center; border: 1px solid black; word-wrap: break-word; text-align: center; width: 100px;"><b>' . $c . '</b></th>';
        }
        $detail_tr .= '</tr>';
        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td rowspan="2" style="vertical-align:center; border: 1px solid black; ;text-align: center; width: 60px;"><b>STT</b></td>
                    <td rowspan="2" style="vertical-align:center; border: 1px solid black; ;text-align: center; width: 220px;"><b>Tên hàng hóa</b></td>
                    <td rowspan="2" style="vertical-align:center; border: 1px solid black; ;text-align: center; width: 220px;"><b>Model</b></td>
                    <td rowspan="2" style="vertical-align:center; border: 1px solid black; ;text-align: center; width: 220px;"><b>Mã hàng hóa</b></td>
                    <td rowspan="2" style="vertical-align:center; border: 1px solid black; ;text-align: center; width: 120px;"><b>Thương hiệu</b></td>
                    <td rowspan="2" style="vertical-align:center; border: 1px solid black; ;text-align: center; width: 100px;"><b>ĐVT</b></td>
                    <td rowspan="2" style="vertical-align:center; border: 1px solid black; ;text-align: center; width: 100px;"><b>SL tồn</b></td>
                    '.$detail.'
                </tr>' . $detail_tr . '
            </thead>
            <tbody>'
            . $rows .
            '</tbody>
        </table>';
        return $table;
    }

    private function basic($data, $filter, $companies) {
        $rows = '';
        foreach ($data as $index => $product) {
            if (isset($filter['product_units'])) {
                $exist = array_filter($filter['product_units'], function ($val) use ($product) {
                    return $val['product_id'] == $product->id;
                });
                $exist = array_values($exist);
            }
            $rows .= '<tr>';
            $rows .= '<td style="vertical-align: center;border: 1px solid black; text-align: center">' . ($index + 1) . '</td>';
            if (!empty($exist) && isset($exist[0]['unit'])) {
                $unit_id = $exist[0]['unit'];
                $unit = $product->units->where('unit_id', $unit_id)->first();
                foreach ($filter['columns'] as $name) {
                    if ($name == 'unit') {
                        $rows .= '<td style="vertical-align: center; border: 1px solid black;">' . str_replace('&', ' &amp; ', $unit->name) .' (x' . $unit->unit_coefficient . ')'. '</td>';
                    }
                    else if ($name == 'qty_total_c') {
                        $qty_total_c = round($product->qty_total_c / $unit->unit_coefficient, 2);
                        $rows .= '<td style="vertical-align: center; border: 1px solid black;">' . str_replace('&', ' &amp; ', $qty_total_c) . '</td>';
                    } else {
                        $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product[$name]) . '</td>';
                    }
                }
            } else {
                foreach ($filter['columns'] as $name) {
                    if ($name == 'unit') {
                        $unit = $product->units[0]->name;
                        if ($product->units[0]->unit_coefficient != 1) {
                            $unit .= ' (x' . $product->units[0]->unit_coefficient . ')';
                        }
                        $rows .= '<td style="vertical-align: center; border: 1px solid black;">' . str_replace('&', ' &amp; ', $unit) . '</td>';
                    } else {
                        $rows .= '<td style="vertical-align: center; border: 1px solid black; word-wrap: break-word">' . str_replace('&', ' &amp; ', $product[$name]) . '</td>';
                    }
                }
            }
            $rows .= '</tr>';
        }
        $table = '<table style="width: 100%">
            <thead>
                <tr>
                    <td style="vertical-align:center; border: 1px solid black; ;text-align: center; width: 60px;"><b>STT</b></td>
                    <td style="vertical-align:center; border: 1px solid black; ;text-align: center; width: 220px;"><b>Tên hàng hóa</b></td>
                    <td style="vertical-align:center; border: 1px solid black; ;text-align: center; width: 220px;"><b>Model</b></td>
                    <td style="vertical-align:center; border: 1px solid black; ;text-align: center; width: 220px;"><b>Mã hàng hóa</b></td>
                    <td style="vertical-align:center; border: 1px solid black; ;text-align: center; width: 120px;"><b>Thương hiệu</b></td>
                    <td style="vertical-align:center; border: 1px solid black; ;text-align: center; width: 100px;"><b>ĐVT</b></td>
                    <td style="vertical-align:center; border: 1px solid black; ;text-align: center; width: 100px;"><b>SL tồn</b></td>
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
                    $lastColumn = 'G';
                    // Duyệt qua từng ô trong khoảng H4 đến J(n)
                    for ($row = 7; $row <= $lastRow; $row++) {
                        $cellValue = $event->getSheet()->getCell('G' . $row)->getValue();
                        $formatCode = ($cellValue != 0) ? '###,###,###' : '0';

                        $event->getSheet()->getStyle('G' . $row)
                            ->getNumberFormat()
                            ->setFormatCode($formatCode);
                    }
                }
                // $cellRange1 = 'J5:J'  . $lastRow;
                // $cellRange2 = 'K5:K'  . $lastRow;
                // $cellRange3 = 'L5:L'   . $lastRow;
                // $cellRange4 = 'M5:M'   . $lastRow;
                // $cellRange5 = 'N5:N'   . $lastRow;
                // $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                // $event->sheet->getStyle($cellRange2)->getNumberFormat()->setFormatCode('###,###,###');
                // $event->sheet->getStyle($cellRange3)->getNumberFormat()->setFormatCode('###,###,###');
                // $event->sheet->getStyle($cellRange4)->getNumberFormat()->setFormatCode('###,###,###');
                // $event->sheet->getStyle($cellRange5)->getNumberFormat()->setFormatCode('###,###,###');
                // for ($row = 5; $row <= $lastRow; $row++) {
                //     $cellValue = $event->getSheet()->getCell('O' . $row)->getValue();
                //     $formatCode = ($cellValue != 0) ? '###,###,###' : '0';
                //     $event->sheet->getStyle('O' . $row)->getNumberFormat()->setFormatCode($formatCode);
                // }
            }
        ];
    }
}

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

class MultiWarehouseReport implements FromView, WithEvents
{
    use Exportable;

    protected $product_start = 10;

    public function forData($data, $filter)
    {
        $this->warehouses = [];
        foreach ($filter['warehouses'] as $w) {
            $this->warehouses[$w->id] = $w->code . " - " . $w->name;
        }
        $this->products = $data;
        $this->filter = $filter;

        return $this;
    }

    public function view(): View
    {
        $products = $this->products;
        $warehouses = $this->warehouses;
        $filter = $this->filter;
        $colspan = count($this->filter['warehouses']) + 7;

        return view('warehouse.warehouse_reports.exports.multi_warehouse_report',
            compact('products', 'warehouses', 'filter', 'colspan'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $cell_start = 'A1';
                $cell_finish = 'AG'.(count($this->products) + 11);
                $cellRange = $cell_start . ':' .$cell_finish;
                $border_end = $this->product_start + count($this->products) + 1;
                $end_col = Coordinate::stringFromColumnIndex(count($this->filter['warehouses']) + 7);
                $border_cell_range = 'A' . $this->product_start . ':' . $end_col . $border_end;
                $event->sheet->getDelegate()->getStyle($border_cell_range)->getBorders()->getAllBorders()->setBorderStyle("thin");
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setName('Times New Roman');

            },
        ];
    }
}

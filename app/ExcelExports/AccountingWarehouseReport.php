<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class AccountingWarehouseReport implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $filter) {
        $this->data = $data;
        $this->filter = $filter;
        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $filter = $this->filter;
        return view('warehouse.warehouse_reports.exports.accounting_warehouse_report', compact('data', 'filter'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $cellRange = 'A1:H500';
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setName('Times New Roman');
            },
        ];
    }
}

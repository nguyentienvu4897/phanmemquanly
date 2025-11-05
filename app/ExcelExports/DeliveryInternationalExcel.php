<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;

class DeliveryInternationalExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data) {
        $this->data = $data;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;

        return view('reports.exports.delivery_international_export', compact('data'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $cellRange = 'A5:F9';
                $event->sheet->getStyle($cellRange)->getAlignment()->setWrapText(true);
                for ($i = 5; $i <= 8; $i++) {
                    $event->sheet->getDelegate()->getRowDimension($i)->setRowHeight(50);
                }
                // $columns = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L', 'M', 'N', 'O', 'P'];
                // foreach ($columns as $column) {
                //     $event->sheet->getDelegate()->getColumnDimension($column)->setAutoSize(true);
                // }
            },
        ];
    }
}

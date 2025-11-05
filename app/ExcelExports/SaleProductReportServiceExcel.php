<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;

class SaleProductReportServiceExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data) {
        $this->data = $data;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;

        return view('reports.exports.sale_product_report_service', compact('data'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $range = 'A5:H5';
                $event->sheet->getStyle($range)->getAlignment()->setWrapText(true);
            }
        ];
    }
}

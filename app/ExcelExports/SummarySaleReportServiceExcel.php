<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;

class SummarySaleReportServiceExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $count) {
        $this->data = $data;
        $this->count = $count;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;

        return view('reports.exports.summary_sale_report_service_export', compact('data'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $range = 'A4:O4';
                $range1 = 'E5:O'. ($this->count + 5);
                $event->sheet->getStyle($range)->getAlignment()->setWrapText(true);
                $event->sheet->getStyle($range1)->getNumberFormat()->setFormatCode('###,###,###');
            }
        ];
    }
}

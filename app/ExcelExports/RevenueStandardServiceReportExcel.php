<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;

class RevenueStandardServiceReportExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data) {
        $this->data = $data;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;

        return view('reports.exports.revenue_standard_service_report', compact('data'));
    }

    public function registerEvents(): array
    {
        if (isset($this->data['count_data'])) {
            return [
                AfterSheet::class => function (AfterSheet $event) {
                    $lastRow = $this->data['count_data'] + 7;
                    $range1 = 'D7:M' .$lastRow;
                    $event->sheet->getStyle($range1)->getNumberFormat()->setFormatCode('###,###,###');
                    $range = 'A5:N6';
                    $event->sheet->getStyle($range)->getAlignment()->setWrapText(true);
                }
            ];
        }

        return [];
    }
}

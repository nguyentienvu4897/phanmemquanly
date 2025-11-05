<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;

class BySalesStaffServiceDetailExcel implements FromView, WithEvents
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

        return view('reports.exports.by_sales_staff_service_detail_export', compact('data'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $count = $this->count;
                $range = 'A4:E4';
                $range1 = 'E5:E'. ($count + 6);
                $range2 = 'F5:F'. ($count + 6);
                $event->sheet->getStyle($range)->getAlignment()->setWrapText(true);
                $event->sheet->getStyle($range1)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($range2)->getNumberFormat()->setFormatCode('###,###,###');
            }
        ];
    }
}

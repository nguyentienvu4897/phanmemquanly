<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Events\AfterSheet;

class ReportOrderReportProcessExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $request)
    {
        $this->data = $data;
        $this->request = $request;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $request = $this->request;

        return view('reports.exports.order_report_process_export', compact('data', 'request'));
    }

    public function registerEvents(): array
    {
        return [
//            AfterSheet::class => function (AfterSheet $event) {
//                $cellRange1 = 'E4:E' . (4 + $this->count);
//                $cellRange2 = 'F4:F' . (4 + $this->count);
//                $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
//                $event->sheet->getStyle($cellRange2)->getNumberFormat()->setFormatCode('###,###,###');
//            }
            ];
    }

}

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

class SelfInventoryReportExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $request, $count)
    {
        $this->data = $data;
        $this->request = $request;
        $this->count = $count;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $request = $this->request;

        return view('reports.exports.self_inventory_report_export', compact('data','request'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $count = $this->count;
                $range1 = 'E6:F'. ($count + 6);
                $event->sheet->getStyle($range1)->getNumberFormat()->setFormatCode('###,###,###');
            }
        ];
    }

}

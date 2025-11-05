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

class CommissionSettlementQuaterDetailExcel implements FromView, WithEvents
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

        return view('reports.exports.commission_settlement_quater_detail', compact('data','request'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $count = $this->count;
                $range = 'A6:P6';
                $range1 = 'C6:C' . ($count + 6);
                $range2 = 'E7:P'. ($count + 7);

                $event->sheet->getStyle($range1)->getAlignment()->setWrapText(true);
                $event->sheet->getStyle($range)->getAlignment()->setWrapText(true);
                $event->sheet->getStyle($range2)->getNumberFormat()->setFormatCode('###,###,###');

            }
        ];
    }

}

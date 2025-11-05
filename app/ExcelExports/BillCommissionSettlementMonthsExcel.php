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

class BillCommissionSettlementMonthsExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $count)
    {
        $this->data = $data;
        $this->count = $count;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;

        return view('reports.exports.bill_commission_settlement_month', compact('data'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $cellRange2 = 'F4:F' . (4 + $this->count);
                $event->sheet->getStyle($cellRange2)->getNumberFormat()->setFormatCode('###,###,###');
            }
            ];
    }

}

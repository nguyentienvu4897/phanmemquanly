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

class AccountingStockCardProductExport implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $request, $collect)
    {
        $this->data = $data;
        $this->request = $request;
        $this->collect = $collect;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $request = $this->request;

        return view('reports.exports.accounting_stock_card_export', compact('data', 'request'));
    }

    public function registerEvents(): array
    {
        $count = $this->collect['details']->count();

        return [
            AfterSheet::class => function (AfterSheet $event) use ($count) {
                $cellRange1 = 'F8:F' . (20 + $count);
                $cellRange2 = 'G8:G' . (20 + $count);
                $cellRange3 = 'H8:H' . (20 + $count);
                $cellRange4 = 'I8:I' . (20 + $count);
                $cellRange5 = 'J8:J' . (20 + $count);
                $cellRange6 = 'K8:K' . (20 + $count);
                $cellRange7 = 'L8:L' . (20 + $count);

                $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange2)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange3)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange4)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange5)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange6)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange7)->getNumberFormat()->setFormatCode('###,###,###');
            }
            ];
    }
}

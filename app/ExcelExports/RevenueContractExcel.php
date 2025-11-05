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

class RevenueContractExcel implements FromView, WithEvents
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

        return view('reports.exports.revenue_contract_export', compact('data','request'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $cellRange1 = 'F4:F' . (6 + $this->count);
                $cellRange2 = 'G4:G' . (6 + $this->count);
                $cellRange3 = 'H4:H' . (6 + $this->count);
                $cellRange4 = 'I4:I' . (6 + $this->count);
                $cellRange5 = 'J4:J' . (6 + $this->count);
                $cellRange6 = 'K4:K' . (6 + $this->count);
                $cellRange7 = 'L4:L' . (6 + $this->count);
                $cellRange8 = 'M4:M' . (6 + $this->count);
                $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange2)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange3)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange4)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange5)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange6)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange7)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange8)->getNumberFormat()->setFormatCode('###,###,###');
            }];
    }

}

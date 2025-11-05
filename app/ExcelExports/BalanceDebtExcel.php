<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class BalanceDebtExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $request) {
        $this->data = $data;
        $this->request = $request;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $request = $this->request;

        return view('reports.exports.balace_debt_export', compact('data', 'request'));
    }

    public function registerEvents(): array
    {
        $count = count($this->data['data']['data']);

        if($this->request->currency == 1){
            return [
                AfterSheet::class => function (AfterSheet $event) use ($count) {
                    $cellRange1 = 'D7:D' . (8 + $count);
                    $cellRange2 = 'E7:E' . (8 + $count);
                    $cellRange3 = 'F7:F' . (8 + $count);
                    $cellRange4 = 'G7:G' . (8 + $count);
                    $cellRange5 = 'H7:H' . (8 + $count);
                    $cellRange6 = 'I7:I' . (8 + $count);

                    $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange2)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange3)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange4)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange5)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange6)->getNumberFormat()->setFormatCode('###,###,###');
                }];
        }

        return [
            AfterSheet::class => function (AfterSheet $event) use ($count) {
                $cellRange1 = 'D7:D' . (8 + $count);
                $cellRange2 = 'E7:E' . (8 + $count);
                $cellRange3 = 'F7:F' . (8 + $count);
                $cellRange4 = 'G7:G' . (8 + $count);
                $cellRange5 = 'H7:H' . (8 + $count);
                $cellRange6 = 'I7:I' . (8 + $count);
                $cellRange7 = 'J7:J' . (8 + $count);
                $cellRange8 = 'K7:K' . (8 + $count);
                $cellRange9 = 'L7:L' . (8 + $count);
                $cellRange10 = 'M7:M' . (8 + $count);
                $cellRange11 = 'N7:N' . (8 + $count);
                $cellRange12 = 'O7:O' . (8 + $count);

                $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange2)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange3)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange4)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange5)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange6)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange7)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange8)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange9)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange10)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange11)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange12)->getNumberFormat()->setFormatCode('###,###,###');
            }];
    }

}

<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;

class BuyServiceRequestExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data) {
        $this->data = $data;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;

        return view('reports.exports.buy_service_request_export', compact('data'));
    }

    public function registerEvents(): array
    {
        if (isset($this->data['TYPE']) && $this->data['TYPE'] == 'detail') {
            return [
                AfterSheet::class => function (AfterSheet $event) {
                    $lastRow = $this->data['COUNT_ROW'] + 12;
                    if ($this->data['COLSPAN'] == 9) {
                        $cellRange1 = 'D10:H'  . $lastRow;
                    } else {
                        $cellRange1 = 'D10:F'  . $lastRow;
                    }

                    $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                }
            ];
        }
        return [];
    }
}

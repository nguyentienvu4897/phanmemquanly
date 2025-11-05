<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;

class WarningProductDeliveryServiceExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data) {
        $this->data = $data;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;

        return view('reports.exports.warning_product_delivery_service_export', compact('data'));
    }

    public function registerEvents(): array
    {
        return [
            // AfterSheet::class => function (AfterSheet $event) {
            //     $lastRow = $this->data['count_data'] + 5;
            //     $cellRange1 = 'D6:D'  . $lastRow;
            //     $event->sheet->getStyle($cellRange1)->getAlignment()->setWrapText(true);
            //     // $cellRange2 = 'H5:Q'  . $lastRow;
            //     // $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
            //     // $event->sheet->getStyle($cellRange2)->getNumberFormat()->setFormatCode('###,###,###');
            // }
        ];
    }
}

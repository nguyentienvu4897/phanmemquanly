<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;

class BonusBusinessContractReportServiceExport implements FromView, WithEvents
{
    use Exportable;

    public function forData($data) {
        $this->data = $data;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;

        return view('reports.exports.position_inventory_list', compact('data'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $range1 = 'E5:E'. (8 + $this->data['COUNT_ROW']);
                $range2 = 'F5:F'. (8 + $this->data['COUNT_ROW']);
                $range3 = 'G5:G'. (8 + $this->data['COUNT_ROW']);
                $range4 = 'H5:H'. (8 + $this->data['COUNT_ROW']);
                $range5 = 'I5:I'. (8 + $this->data['COUNT_ROW']);
                $range6 = 'J5:J'. (8 + $this->data['COUNT_ROW']);
                $event->sheet->getStyle($range1)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($range2)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($range3)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($range4)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($range5)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($range6)->getNumberFormat()->setFormatCode('###,###,###');
            }
        ];
    }
}

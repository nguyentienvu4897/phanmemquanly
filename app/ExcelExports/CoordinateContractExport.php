<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class CoordinateContractExport implements FromView, WithEvents
{
    use Exportable;

    public function forData($data)
    {
        $this->data = $data;
        return $this;
    }

    public function view(): View
    {
        $data = $this->data;

        return view('reports.exports.coordinate_contract_export', compact('data'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $count = $this->data['COUNT_NUMBER'] + 6;
                // $cellRange1 = 'G5:G' . (8 + count($this->data['collections']));
                // $cellRange2 = 'H5:H' . (8 + count($this->data['collections']));
                $event->sheet->getStyle('D5:D' . $count)->getNumberFormat()->setFormatCode('#,##0');
                // $event->sheet->getStyle($cellRange2)->getNumberFormat()->setFormatCode('###,###,###');
            }];
    }

}

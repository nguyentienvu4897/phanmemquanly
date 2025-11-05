<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class AccountDetailExcel implements FromView, WithEvents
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
        return view('reports.exports.account_detail_export', compact('data'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $cellRange1 = 'G5:G' . (8 + count($this->data['collections']));
                $cellRange2 = 'H5:H' . (8 + count($this->data['collections']));
                $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange2)->getNumberFormat()->setFormatCode('###,###,###');
            }];
    }
}

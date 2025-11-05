<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class AccountDetailReportServiceExport implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $type, $count) {
        $this->data = $data;
        $this->type = $type;
        $this->count = $count;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;

        return view('reports.exports.account_detail_report_export', compact('data'));
    }

    public function registerEvents(): array
    {
        $count = $this->count;
        if ($this->type == 1) {
            return [
                AfterSheet::class => function (AfterSheet $event) use ($count) {
                    $cellRange1 = 'H6:K' . (9 + $count);

                    $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                }
            ];
        } else {
            return [
                AfterSheet::class => function (AfterSheet $event) use ($count) {
                    $cellRange1 = 'I6:M' . (9 + $count);

                    $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                }
            ];
        }


    }

}

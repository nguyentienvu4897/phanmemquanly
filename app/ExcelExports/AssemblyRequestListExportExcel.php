<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;

class AssemblyRequestListExportExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $type) {
        $this->data = $data;
        $this->type = $type;
        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $type = $this->type;
        if ($type == 'detail') {
            return view('reports.exports.assembly_request', compact('data'));
        } else {
            return view('reports.exports.assembly_request_list', compact('data'));
        }
    }

    public function registerEvents(): array
    {
        $data = $this->data;
        // if (isset($data['TU_NGAY']) && isset($data['DEN_NGAY'])) {
        //     return [
        //         AfterSheet::class => function (AfterSheet $event) {
        //             $range = 'A5:J5';
        //             $event->sheet->getStyle($range)->getAlignment()->setWrapText(true);
        //         }
        //     ];
        // }
        // else {
            return [];
        // }
    }
}

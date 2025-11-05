<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class BillAdjustDeptRequestExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $billIncome)
    {
        $this->data = $data;
        $this->billIncome = $billIncome;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $billIncome = $this->billIncome;

        return view('reports.exports.bill_adjust_dept_request_export', compact('data', 'billIncome'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $cellRange = 'A8:H8';
                $event->sheet->getDelegate()->getStyle($cellRange)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                        ],
                    ],
                ]);
            },
        ];

    }
}

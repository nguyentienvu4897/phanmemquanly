<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class BillIncomeExcel implements FromView, WithEvents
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

        return view('reports.exports.billIncome_export', compact('data', 'billIncome'));
    }

    public function registerEvents(): array
    {
        if ($this->billIncome->details()->count() > 1) {
            if ($this->billIncome->bill_income_request->type_money_id == 1) {
                return [
                    AfterSheet::class => function (AfterSheet $event) {
                        $cellRange = 'A9:H10';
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

            return [
                AfterSheet::class => function (AfterSheet $event) {
                    $cellRange = 'A9:I10';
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

        return [];
    }
}

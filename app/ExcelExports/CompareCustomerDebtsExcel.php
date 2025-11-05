<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Events\AfterSheet;

class CompareCustomerDebtsExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $request)
    {
        $this->data = $data;
        $this->request = $request;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $request = $this->request;

        return view('reports.exports.compare_customer_debt', compact('data','request'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $range = 'A5:L6';
                $event->sheet->getStyle($range)->getAlignment()->setWrapText(true);
            },
        ];
    }

}

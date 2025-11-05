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

class ChangeSummaryExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $count)
    {
        $this->data = $data;
        $this->count = $count;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;

        return view('reports.exports.accounting_change_summary', compact('data'));
    }

    public function registerEvents(): array
    {
        return [

        ];
    }

}

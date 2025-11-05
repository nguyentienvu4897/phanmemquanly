<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;

class StockTransferReportServiceExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data) {
        $this->data = $data;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;

        return view('reports.exports.stock_transfer_report_export', compact('data'));
    }

    public function registerEvents(): array
    {
        return [
            
        ];
    }
}

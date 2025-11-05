<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class BillPaymentRequestExcel implements FromView, WithEvents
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

        return view('reports.exports.billpayment_request_export', compact('data', 'billIncome'));
    }

    public function registerEvents(): array
    {
        return [];
    }
}

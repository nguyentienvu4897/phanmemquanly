<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class CompareCustomerDebtSheet implements FromView, WithTitle
{
    use Exportable;

    public function forData($data)
    {
        $this->data = $data;

        return $this;
    }

    public function title(): string
    {

        return $this->data['name'];
    }

    public function view(): View
    {
        $data = $this->data['table'];

        return view('reports.exports.compare_customer_debt', compact('data'));
    }
}

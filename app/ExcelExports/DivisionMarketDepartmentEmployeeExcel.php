<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class DivisionMarketDepartmentEmployeeExcel implements FromView
{
    use Exportable;

    protected $ah = [];

    public function forData($data)
    {
        $this->data = $data;
        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        return view('reports.exports.division_market_employee_export', compact('data'));
    }

}

<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;


class ContractEligibleMonthlyAccountingExport implements FromView
{
    use Exportable;

    public function forData($data, $filter) {
        $this->data = $data;
        $this->filter = $filter;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $filter = $this->filter;

        return view('reports.exports.contract_eligible_month_accounting', compact('data', 'filter'));
    }

}


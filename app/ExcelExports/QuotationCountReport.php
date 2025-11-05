<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;

class QuotationCountReport implements FromView
{
    use Exportable;

    public function forData($data, $summary) {
        $this->data = $data;
        $this->summary = $summary;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $summary= $this->summary;
        return view('reports.exports.quotation_count', compact('data', 'summary'));
    }
}

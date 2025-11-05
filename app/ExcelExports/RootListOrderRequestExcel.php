<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class RootListOrderRequestExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data)
    {
        $this->data = $data;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        return view('reports.exports.root_list_order_request_export', compact('data'));
    }

    public function registerEvents(): array
    {
        return [];
    }
}

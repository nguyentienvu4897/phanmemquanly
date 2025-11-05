<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ListDetailDebtEmployeeExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $request, $count)
    {
        $this->data = $data;
        $this->request = $request;
        $this->count = $count;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $request = $this->request;

        return view('reports.exports.list_detail_debt_employee_export', compact('data', 'request'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                if ($this->request->type_report == 1) {
                    $cellRange1 = 'I8:I' . $this->count;
                    $cellRange2 = 'J8:I' . $this->count;
                } else {
                    $cellRange1 = 'M8:M' . $this->count;
                    $cellRange2 = 'N8:N' . $this->count;
                }

                $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange2)->getNumberFormat()->setFormatCode('###,###,###');
            }];
    }
}

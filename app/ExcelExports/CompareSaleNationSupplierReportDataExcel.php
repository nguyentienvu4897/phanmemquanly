<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class CompareSaleNationSupplierReportDataExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $collection, $request)
    {
        $this->data = $data;
        $this->collection = $collection;
        $this->request = $request;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $request = $this->request;
        return view('reports.exports.sale_supplier_report_data_export', compact('data', 'request'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $cellRange1 = 'F7:P' . (7 + (int) $this->data['num']);
                $cellRange2 = 'A7:P8';
                $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,##0.00');
                $event->sheet->getStyle($cellRange2)->getAlignment()->setWrapText(true);
            }];

    }
}

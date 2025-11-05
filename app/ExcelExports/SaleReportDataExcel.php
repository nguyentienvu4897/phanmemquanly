<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class SaleReportDataExcel implements FromView, WithEvents
{
    use Exportable;

    protected $data;
    protected $collection;
    protected $type;

    public function forData($data, $collection, $type)
    {
        $this->data = $data;
        $this->collection = $collection;
        $this->type = $type;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;

        return view('reports.exports.sale_report_data_export', compact('data'));
    }

    public function registerEvents(): array
    {
        $type = $this->type;

        if($type == 'rule_contract') {
            return [
                AfterSheet::class => function (AfterSheet $event) {
                    $cellRange1 = 'G5:P' . (5 + count($this->collection['data']));
                    $cellRange2 = 'A3:P4';
                    $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange2)->getAlignment()->setWrapText(true);
                }];
        } else if($type == 'debt_detail') {
            return [
                AfterSheet::class => function (AfterSheet $event) {
                    $cellRange1 = 'F5:O' . (5 + count($this->collection['data']));
                    $cellRange2 = 'A3:O4';
                    $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange2)->getAlignment()->setWrapText(true);
                }];
        } else {
            return [
                AfterSheet::class => function (AfterSheet $event) {
                    $cellRange1 = 'C5:L' . (5 + count($this->collection['data']));
                    $cellRange2 = 'A3:L4';
                    $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                    $event->sheet->getStyle($cellRange2)->getAlignment()->setWrapText(true);
                }];
        }

    }
}

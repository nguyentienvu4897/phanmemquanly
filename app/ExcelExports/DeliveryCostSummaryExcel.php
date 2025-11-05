<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;
use App\Quotation;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class DeliveryCostSummaryExcel implements FromView, WithEvents
{
    use Exportable;

    private $border_start = 9;

    public function forData($data) {
        $this->data = $data;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        return view('common.delivery_cost_summaries.delivery_cost_summary_excel', compact('data'));
    }

    public function registerEvents(): array
    {
        return [
            BeforeSheet::class    => function(BeforeSheet $event) {
                $cellRange = 'A1:Z500';
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(14);
            },
            AfterSheet::class    => function(AfterSheet $event) {
                $cellRange = 'A1:L500';
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setName('Times New Roman');

                $data = $this->data;
                $border_end = $this->border_start + 3 + count($data['ROADS']);
                $column_end = 2;
                foreach($data['BASE_QUOTATION']['payloads'] as $payload) {
                    $column_end = $column_end + count($data['QUOTATIONS']) + 1;
                }
                $end_col =  Coordinate::stringFromColumnIndex($column_end);
                $border_cell_range = 'A'.$this->border_start.':'.$end_col.$border_end;
                $event->sheet->getDelegate()->getStyle($border_cell_range)->getBorders()->getAllBorders()->setBorderStyle("thin");
                $event->sheet->getDelegate()->getStyle("A".$this->border_start.":$end_col".($this->border_start + 2))->getFont()->setBold( true );
                foreach(range('A',$end_col) as $columnID) {
                    $event->sheet->getDelegate()->getColumnDimension($columnID)->setAutoSize(true);
                }
            },
        ];
    }
}

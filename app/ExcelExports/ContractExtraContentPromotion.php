<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ContractExtraContentPromotion implements FromView, WithEvents
{
    use Exportable;
    private $product_start = 3;

    public function forData($data) {
        $this->data = $data;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        return view('contracts.exports.extra_content_promotion', compact('data'));
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $cellRange = 'A1:L500';
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setName('Times New Roman');

                foreach ($event->sheet->getDelegate()->getDrawingCollection() as $drawing) {
                    $drawing->setOffsetX(5);
                    $drawing->setOffsetY(5);
                }

                $product_end = $this->product_start + count($this->data['HANG_HOA']);
                for ($i = $this->product_start; $i <= $product_end; $i++) {
                    $event->sheet->getDelegate()->getRowDimension($i)->setRowHeight(-1);
                }
            },
        ];
    }
}

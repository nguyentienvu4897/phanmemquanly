<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Events\AfterSheet;

class DeliveryContractDetailExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $object)
    {
        $this->data = $data;
        $this->object = $object;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $object = $this->object;

        return view('reports.exports.delivery_contract_detail', compact('data', 'object'));
    }


    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                /** @var Sheet $sheet */
                $sheet = $event->sheet;

                $sheet->mergeCells('C1:D1');
            },
        ];
    }

}


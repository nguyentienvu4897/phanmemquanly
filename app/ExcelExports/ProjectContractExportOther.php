<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ProjectContractExportOther implements FromView, WithEvents
{
    use Exportable;

    private $contract;
    private $vat_percent;

    public function __construct($contract, $vat_percent)
    {
        $this->contract = $contract;
        $this->vat_percent = $vat_percent;
    }

    public function view(): View
    {
        $costs = $this->contract->costs()->where('discount', $this->vat_percent)->get();
        return view('sale.project_contracts.exports.export-other', [
            'contract' => $this->contract,
            'costs' => $costs
        ]);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class    => function(AfterSheet $event) {
                $cellRange = 'A1:L500';
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setName('Times New Roman');
            },
        ];
    }

}

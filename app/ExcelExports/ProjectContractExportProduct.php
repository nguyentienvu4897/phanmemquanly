<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ProjectContractExportProduct implements FromView, WithEvents
{
    use Exportable;

    private $contract;
    private $vat_percent;
    private $with_price;

    public function __construct($contract, $vat_percent, $with_price)
    {
        $this->contract = $contract;
        $this->vat_percent = $vat_percent;
        $this->with_price = $with_price;
    }

    public function view(): View
    {
        $tab = $this->contract->tabs()->where('vat_percent', $this->vat_percent)->first();
        $products = $tab ? $tab->products : [];
        return view('sale.project_contracts.exports.export-product', [
            'contract' => $this->contract,
            'products' => $products,
            'with_price' => $this->with_price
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

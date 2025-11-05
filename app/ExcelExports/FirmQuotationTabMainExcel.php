<?php

namespace App\ExcelExports;

use App\Services\PrintTemplate\FirmQuotationPrint;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Events\BeforeSheet;
use App\Quotation;

class FirmQuotationTabMainExcel implements FromView, WithTitle
{
    use Exportable;

    protected $sum;
    protected $quotation;
    protected $tab;


    public function forData($sum, $tab, $quotation) {
        $this->sum = $sum;
        $this->tab = $tab;
        $this->quotation = $quotation;

        return $this;
    }

    public function view(): View
    {
        $s = new FirmQuotationPrint();
        $data = $s->getPrintSyntheTemplate4Excel($this->quotation, 1, false);
        $data['PRODUCT_TAB_1'] = $s->getTabProuductTable4Excel($this->tab);

        $sum = $this->sum;
        return view('sale.firm.quotations.exports.quotation_excel_detail', compact('data', 'sum'));
    }

    public function registerEvents(): array
    {
        return [
        ];
    }

    public function title(): string
    {
        return $this->tab->name;
    }
}

<?php

namespace App\ExcelExports;

use App\Services\Warehouse\WarehouseReportService;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Events\AfterSheet;

class StockCardExcel implements FromView, WithEvents
{
    use Exportable;

    public function forData($data, $request, $collects)
    {
        $this->data = $data;
        $this->request = $request;
        $this->collects = $collects;

        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $request = $this->request;

        return view('reports.exports.stock_card_export', compact('data', 'request'));
    }

    public function registerEvents(): array
    {

        $data = WarehouseReportService::formatStockCardData($this->collects);

        $sumDetailLots = $data['details']->sum(function ($item) {
           return $item->detailLots->count();
        });

        return [
            AfterSheet::class => function (AfterSheet $event) use ($sumDetailLots) {
                $cellRange1 = 'E10:E' . (12 + $sumDetailLots);
                $cellRange2 = 'F10:F' . (12 + $sumDetailLots);
                $cellRange3 = 'I10:I' . (12 + $sumDetailLots);
                $event->sheet->getStyle($cellRange1)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange2)->getNumberFormat()->setFormatCode('###,###,###');
                $event->sheet->getStyle($cellRange3)->getNumberFormat()->setFormatCode('###,###,###');
            }];
    }
}

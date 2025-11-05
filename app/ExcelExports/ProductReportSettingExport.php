<?php

namespace App\ExcelExports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use \Carbon\Carbon;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProductReportSettingExport implements FromView
{
    use Exportable;

    private $titles;
    private $column;
    private $column_prices;
    private $columnsTitlePrices;
    private $data;

    public function forData($titles, $column, $column_prices, $columnsTitlePrices, $data) {
        $this->titles = $titles;
        $this->column = $column;
        $this->column_prices = $column_prices;
        $this->columnsTitlePrices = $columnsTitlePrices;
        $this->data = $data;
        return $this;
    }

    public function view(): View
    {
        $data = $this->data;
        $column = $this->column;
        $titles = $this->titles;
        $column_prices = $this->column_prices;
        $columnsTitlePrices = $this->columnsTitlePrices;
        $price = 0;
        foreach ($titles as $title) {
            if ($title == 'Giá vốn' || $title == 'Giá bán lẻ' || $title == 'Giá bán lô' || $title == 'Giá đaị lý 1' || $title == 'Giá đaị lý 2' || $title == 'Giá đaị lý 3') {
                $price = 1;
            }
        }

        return view('products.exports.product_seting_export', compact('data', 'column', 'titles', 'column_prices', 'columnsTitlePrices', 'price'));
    }

    public function styles(Worksheet $sheet)
    {

    }
}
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
use Maatwebsite\Excel\Events\BeforeSheet;
use App\Quotation;

class FirmQuotationDetailExcel implements WithMultipleSheets
{
    use Exportable;

    protected $quotation;
    protected $data;


    public function forData($data, $quotation) {
        $this->data = $data;
        $this->quotation = $quotation;

        return $this;
    }

//    public function view(): View
//    {
//        $data = $this->data;
//
//        return view('sale.firm.quotations.exports.quotation_excel_detail', compact('data'));
//    }

    public function registerEvents(): array
    {
        return [
        ];
    }

    public function sheets(): array
    {
        $quotation = $this->quotation;
        $tabsProduct = $quotation->tabs;
        $costs = $quotation->costs;
        $revenue_costs = $quotation->revenue_costs;

        $arrays = [];

        // total_cost
        $total_cost_products = 0;
        foreach ($tabsProduct as $tab) {
            foreach ($tab->products as $product) {
                $total_cost_products += $product->price * $product->quantity;
            }
        }

        $total_value_cost = $costs->sum('price');
        $total_value_revenue_cost = $revenue_costs->sum('price');

        $sum = [];
        $sum['TONG_THANH_TIEN'] = ($total_cost_products + $total_value_cost + $total_value_revenue_cost + $quotation->delivery_cost);
        $sum['TONG_THUE'] = ($quotation->total_product_vat + $quotation->total_revenue_vat + $quotation->total_other_vat + $quotation->delivery_vat);
        $sum['THANH_TIEN'] = ( $sum['TONG_THANH_TIEN'] + $sum['TONG_THUE']);
        $sum['BANG_CHU'] = ucfirst(convertNumberToWords($sum['TONG_THANH_TIEN'] + $sum['TONG_THUE'])) .' đồng';

        $tabProduct = $quotation->tabs->shift();
        $arrays[] = (new FirmQuotationTabMainExcel())->forData($sum, $tabProduct, $quotation);

        foreach ($tabsProduct as $tab) {
            $arrays[] = new FirmQuotationTabProductExcel($tab, 'product');
        }

        $revenue_costs = $quotation->revenue_costs;
        $arrays[] = new FirmQuotationTabProductExcel($revenue_costs, 'revenue_cost');

        $costs = $quotation->costs;
        $arrays[] = new FirmQuotationTabProductExcel($costs, 'cost');
        $arrays[] = new FirmQuotationTabProductExcel($quotation, 'delivery_cost');
        $arrays[] = new FirmQuotationTabProductExcel($quotation, 'total_cost', $sum);

        return $arrays;
    }
}

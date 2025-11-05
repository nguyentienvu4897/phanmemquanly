<?php

use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellProduct;
use App\Model\Warehouse\BorrowSellRequestProduct;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use Illuminate\Database\Seeder;

class UpdateExportPriceDB extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $product_export_request_details = ProductExportRequestDetail::query()->with('parent')->whereHas('parent', function ($q) {
            $q->where('status', ProductExportRequest::DA_HACH_TOAN);
        })->get();
        foreach ($product_export_request_details as $product_export_request_detail) {
            $product_export = ProductExport::query()->where('product_export_request_id', $product_export_request_detail->parent_id)->first();
            if  ($product_export) {
                $product_export_detail = ProductExportDetail::query()->where('product_id', $product_export_request_detail->product_id)
                    ->where('parent_id', $product_export->id)->first();
                if ($product_export_detail) {
                    $product_export_request_detail->export_price = $product_export_detail->export_price;
                    $product_export_request_detail->save();
                }
            }

        }

        $borrow_sell_request_products = BorrowSellRequestProduct::query()->whereHas('parent', function ($q) {
            $q->where('status', 1);
        })->get();
        foreach ($borrow_sell_request_products as $borrow_sell_request_product) {
            $borrow_sell = BorrowSell::query()->where('borrow_sell_request_id', $borrow_sell_request_product->parent_id)->first();
            if ($borrow_sell) {
                $borrow_sell_product = BorrowSellProduct::query()->where('parent_id', $borrow_sell->id)->where('product_id', $borrow_sell_request_product->product_id)->first();
                if ($borrow_sell_product) {
                    $borrow_sell_request_product->export_price = $borrow_sell_product->export_price;
                    $borrow_sell_request_product->save();
                }
            }

        }


    }
}

<?php

use App\Model\Order\BuyContractProduct2;
use App\Model\Order\BuyContractProductDetail2;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SyncQtyBuyContract2 extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        BuyContractProductDetail2::query()->update([
            'available_qty' => DB::raw('qty - invoice_qty - annex_qty')
        ]);

        $buy_contract_product2 = BuyContractProduct2::query()->get();
        foreach($buy_contract_product2 as $product) {
            $invoice_qty = 0;
            foreach ($product->details as $detail) {
                $invoice_qty += $detail->invoice_qty;
            }
            $product->invoice_qty = $invoice_qty;
            $product->save();
        }

        BuyContractProduct2::query()->update([
            'available_qty' => DB::raw('qty - invoice_qty - annex_qty')
        ]);
    }
}

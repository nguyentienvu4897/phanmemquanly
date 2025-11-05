<?php

use App\Model\Sale\ServiceContractItem;
use App\Model\Sale\ServiceContractItemProduct;
use Illuminate\Database\Seeder;

class SyncQtyServiceContract extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
//        ServiceContractItem::query()->update([
//            'root_qty' => DB::raw('qty')
//        ]);


        $products = ServiceContractItemProduct::query()->with(['service_quotation_item_product'])->get();

        foreach ($products as $product) {
            if ($product->service_quotation_item_product) {
                $product->root_qty = $product->service_quotation_item_product->qty ?? 0;
            } else {
                $product->root_qty = $product->qty;
            }
            $product->save();
        }
    }
}

<?php

use App\Model\Sale\ServiceQuotationItemProduct;
use App\Model\Sale\ServiceQuotationItem;
use App\Model\Sale\ServiceContractItem;
use App\Model\Sale\ServiceContractItemProduct;
use App\Product;
use Illuminate\Database\Seeder;

class UpdateServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $serviceQuotationItem = ServiceQuotationItem::query()->get();
        $serviceQuotationItemProduct = ServiceQuotationItemProduct::query()->get();
        $serviceContractItem = ServiceContractItem::query()->get();
        $serviceContractItemProduct = ServiceContractItemProduct::query()->get();
        foreach($serviceQuotationItem as $item) {
          $item->origin_price = $item->price;
          $item->save();
        }
        foreach($serviceQuotationItemProduct as $item) {
          $item->origin_price = $item->price;
          $item->save();
        }
        foreach($serviceContractItem as $item) {
          $item->origin_price = $item->price;
          $item->save();
        }
        foreach($serviceContractItemProduct as $item) {
          $item->origin_price = $item->price;
          $item->save();
        }
    }
}

<?php

use App\Model\Product\ProductUnitPrice;
use App\Product;
use Illuminate\Database\Seeder;

class UpdatePriceZitecProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $products = Product::whereNull('company_id')->get();
        // foreach ($products as $product) {
        //     $product->company_id = 1;
        //     $product->save();
        // }

        // $product_unit_prices = ProductUnitPrice::where('price_type_id', 1)->get();
        // foreach ($product_unit_prices as $product_unit_price) {
        //     $new_product_unit_price = new ProductUnitPrice();
        //     $new_product_unit_price->product_unit_id = $product_unit_price->product_unit_id;
        //     $new_product_unit_price->price_type_id = 5;
        //     $new_product_unit_price->price = $product_unit_price->price;
        //     $new_product_unit_price->coefficient = $product_unit_price->coefficient;
        //     $new_product_unit_price->sale_max_percent = $product_unit_price->sale_max_percent;
        //     $new_product_unit_price->save();
        // }
    }
}

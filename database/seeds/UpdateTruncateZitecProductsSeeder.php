<?php

use App\Product;
use Illuminate\Database\Seeder;

class UpdateTruncateZitecProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // $products = Product::whereIn('id', [
        // ])->get();

        // foreach ($products as $product) {
        //     foreach ($product->units as $unit) {
        //         if (method_exists($unit, 'prices')) {
        //             $unit->prices()->delete();
        //         }
        //     }
        //     $product->units()->delete();
        //     $product->delete();
        // }
    }
}

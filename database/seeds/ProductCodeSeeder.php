<?php

use Illuminate\Database\Seeder;
use App\Product;

class ProductCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = Product::all();
        DB::beginTransaction();
        foreach ($products as $p) {
            $p->code = $p->id;
            $p->save();
        }
        foreach ($products as $p) {
            $p->generateCode();
        }
        DB::commit();
    }
}

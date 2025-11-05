<?php

use Illuminate\Database\Seeder;
use App\Product;

class BarcodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::beginTransaction();
        try {
            $products = Product::all();
            foreach($products as $p) {
                if (!$p->barcode_id && count($p->barcodes) == 1) {
                    $p->barcode_id = $p->barcodes[0]->id;
                    $p->save();
                }
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

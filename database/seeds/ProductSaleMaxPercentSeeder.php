<?php

use Illuminate\Database\Seeder;
use App\Product;
use App\Model\Product\TmpProduct;
use App\Model\Product\ProductUnit;
use App\Model\Product\ProductUnitPrice;
use App\Model\Product\TmpProductUnit;
use App\Model\Product\TmpProductUnitPrice;

class ProductSaleMaxPercentSeeder extends Seeder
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
            foreach ($products as $p) {
                $unit = ProductUnit::where('product_id', $p->id)->where('is_base', true)->first();
                if ($unit) {

                    $giale = ProductUnitPrice::where('price_type_id', 1)
                        ->where('product_unit_id', $unit->id)->first();
                    if ($giale) {
                        $giale->sale_max_percent = $p->giale['sale_max_percent'];
                        $giale->save();
                    }

                    $giabuon = ProductUnitPrice::where('price_type_id', 2)
                        ->where('product_unit_id', $unit->id)->first();
                    if ($giabuon) {
                        $giabuon->sale_max_percent = $p->giabuon['sale_max_percent'];
                        $giabuon->save();
                    }

                    $daily = ProductUnitPrice::where('price_type_id', 3)
                        ->where('product_unit_id', $unit->id)->first();
                    if ($daily) {
                        $daily->sale_max_percent = $p->daily['sale_max_percent'];
                        $daily->save();
                    }

                    $giakhac = ProductUnitPrice::where('price_type_id', 4)
                        ->where('product_unit_id', $unit->id)->first();
                    if ($giakhac) {
                        $giakhac->sale_max_percent = $p->giakhac['sale_max_percent'];
                        $giakhac->save();
                    }
                }
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

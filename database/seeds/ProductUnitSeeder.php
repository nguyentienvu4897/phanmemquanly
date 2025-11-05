<?php

use Illuminate\Database\Seeder;
use App\Product;
use App\Model\Product\TmpProduct;
use App\Model\Product\ProductUnit;
use App\Model\Product\ProductUnitPrice;
use App\Model\Product\TmpProductUnit;
use App\Model\Product\TmpProductUnitPrice;

class ProductUnitSeeder extends Seeder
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
                if ($p->unit_id) {
                    $unit = ProductUnit::where('product_id', $p->id)->where('unit_id', $p->unit_id)->first();
                    if (!$unit) {
                        $unit = new ProductUnit();
                        $unit->product_id = $p->id;
                        $unit->unit_id = $p->unit_id;
                        $unit->is_base = true;
                        $unit->unit_coefficient = 1;
                        $unit->cost_price = $p->cost_price;
                        $unit->save();

                        $giale = new ProductUnitPrice();
                        $giale->product_unit_id = $unit->id;
                        $giale->price_type_id = 1;
                        $giale->price = $p->giale['price'];
                        $giale->coefficient = $p->giale['coefficient'];
                        $giale->sale_max_percent = $p->giale['sale_max_percent'] || 0;
                        $giale->save();

                        $giabuon = new ProductUnitPrice();
                        $giabuon->product_unit_id = $unit->id;
                        $giabuon->price_type_id = 2;
                        $giabuon->price = $p->giabuon['price'];
                        $giabuon->coefficient = $p->giabuon['coefficient'];
                        $giabuon->sale_max_percent = $p->giabuon['sale_max_percent'] || 0;
                        $giabuon->save();

                        $daily = new ProductUnitPrice();
                        $daily->product_unit_id = $unit->id;
                        $daily->price_type_id = 3;
                        $daily->price = $p->daily['price'];
                        $daily->coefficient = $p->daily['coefficient'];
                        $daily->sale_max_percent = $p->daily['sale_max_percent'] || 0;
                        $daily->save();

                        $giakhac = new ProductUnitPrice();
                        $giakhac->product_unit_id = $unit->id;
                        $giakhac->price_type_id = 4;
                        $giakhac->price = $p->giakhac['price'];
                        $giakhac->coefficient = $p->giakhac['coefficient'];
                        $giakhac->sale_max_percent = $p->giakhac['sale_max_percent'] || 0;
                        $giakhac->save();
                    }
                    $p->unit_id = null;
                    $p->save();
                }
            }

            $tmp_products = TmpProduct::all();
            foreach ($tmp_products as $p) {
                if ($p->unit_id) {
                    $unit = TmpProductUnit::where('product_id', $p->id)->where('unit_id', $p->unit_id)->first();
                    if (!$unit) {
                        $unit = new TmpProductUnit();
                        $unit->product_id = $p->id;
                        $unit->unit_id = $p->unit_id;
                        $unit->is_base = true;
                        $unit->unit_coefficient = 1;
                        $unit->cost_price = $p->cost_price;
                        $unit->save();

                        $giale = new TmpProductUnitPrice();
                        $giale->tmp_product_unit_id = $unit->id;
                        $giale->price_type_id = 1;
                        $giale->price = $p->giale['price'];
                        $giale->coefficient = $p->giale['coefficient'];
                        $giale->sale_max_percent = $p->giale['sale_max_percent'] || 0;
                        $giale->save();

                        $giabuon = new TmpProductUnitPrice();
                        $giabuon->tmp_product_unit_id = $unit->id;
                        $giabuon->price_type_id = 2;
                        $giabuon->price = $p->giabuon['price'];
                        $giabuon->coefficient = $p->giabuon['coefficient'];
                        $giabuon->sale_max_percent = $p->giabuon['sale_max_percent'] || 0;
                        $giabuon->save();

                        $daily = new TmpProductUnitPrice();
                        $daily->tmp_product_unit_id = $unit->id;
                        $daily->price_type_id = 3;
                        $daily->price = $p->daily['price'];
                        $daily->coefficient = $p->daily['coefficient'];
                        $daily->sale_max_percent = $p->daily['sale_max_percent'] || 0;
                        $daily->save();

                        $giakhac = new TmpProductUnitPrice();
                        $giakhac->tmp_product_unit_id = $unit->id;
                        $giakhac->price_type_id = 4;
                        $giakhac->price = $p->giakhac['price'];
                        $giakhac->coefficient = $p->giakhac['coefficient'];
                        $giakhac->sale_max_percent = $p->giakhac['sale_max_percent'] || 0;
                        $giakhac->save();
                    }
                    $p->unit_id = null;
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

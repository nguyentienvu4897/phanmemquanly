<?php

use Illuminate\Database\Seeder;
use App\Model\Sale\ContractPromotion;
use App\Model\Product\ProductUnit;
use App\Product;

class UnitCoefficientPromotion extends Seeder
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
            $products = ContractPromotion::all();
            foreach($products as $p) {
				$product_unit = ProductUnit::where('product_id', $p->product_id)
					->where('unit_id', $p->unit_id)
					->first();
                $p->unit_coefficient = $product_unit ? $product_unit->unit_coefficient : 1;
                $p->save();
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

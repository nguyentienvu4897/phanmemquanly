<?php

use Illuminate\Database\Seeder;
use App\Product;
use App\Model\Product\ProductUnit;
use App\Model\Sale\QuotationProduct;

class AddUnitCoefficientToQuotationProduct extends Seeder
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
            $products = QuotationProduct::all();
            foreach($products as $p) {
                $pu = ProductUnit::where('product_id', $p->product_id)
                    ->where('unit_id', $p->unit_id)
                    ->first();
                if ($pu) $p->unit_coefficient = $pu->unit_coefficient;
                else $p->unit_coefficient = 1;
                $p->save();
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

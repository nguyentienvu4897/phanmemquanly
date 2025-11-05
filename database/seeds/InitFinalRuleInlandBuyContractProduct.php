<?php

use Illuminate\Database\Seeder;
use App\Model\Order\FinalRuleInlandBuyContractProduct;
use App\Model\Order\RuleInlandBuyContractProduct;
use App\Model\Order\RuleInlandBuyContract;

class InitFinalRuleInlandBuyContractProduct extends Seeder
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
            $contracts = RuleInlandBuyContract::where('type', RuleInlandBuyContract::HOP_DONG)->get();
            foreach($contracts as $c) {
                foreach($c->products as $p) {
                    $product = new FinalRuleInlandBuyContractProduct();
                    $product->product_id = $p->product_id;
                    $product->product_name = $p->product_name;
                    $product->model_id = $p->model_id;
                    $product->model_name = $p->model_name;
                    $product->unit_id = $p->unit_id;
                    $product->unit_name = $p->unit_name;
                    $product->brand_id = $p->brand_id;
                    $product->brand_name = $p->brand_name;
                    $product->manufacture_id = $p->manufacture_id;
                    $product->manufacture_name = $p->manufacture_name;
                    $product->origin_id = $p->origin_id;
                    $product->origin_name = $p->origin_name;
                    $product->code = $p->code;
                    $product->supplier_price = $p->supplier_price;
                    $product->note = $p->note;
                    $product->parent_id = $c->id;
                    $product->save();
                }
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

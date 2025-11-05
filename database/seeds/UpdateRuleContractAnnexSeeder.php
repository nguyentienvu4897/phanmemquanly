<?php

use App\Model\Sale\RuleContractAnnex;
use App\Product;
use Illuminate\Database\Seeder;

class UpdateRuleContractAnnexSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $rule_contract_annexes = RuleContractAnnex::query()
            ->with('quotations', 'products', 'final_products')
            ->get();
        foreach ($rule_contract_annexes as $annex) {
            $annex->price_type = $annex->quotations[0]->price_type;
            $annex->save();
            foreach ($annex->products as $product) {
                $product->sale_max_percent = Product::getPriceByUnitAndType($product->product_id, $product->unit_id,
                    $annex->price_type)->sale_max_percent;
                $product->save();
            }

            foreach ($annex->final_products as $product) {
                $product->sale_max_percent = Product::getPriceByUnitAndType($product->product_id, $product->unit_id,
                    $annex->price_type)->sale_max_percent;
                $product->save();
            }
        }
    }
}

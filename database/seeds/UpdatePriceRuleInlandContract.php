<?php

use App\Model\Order\RuleInlandBuyContract;
use App\Model\Order\RuleInlandBuyContractProduct;
use Illuminate\Database\Seeder;

class UpdatePriceRuleInlandContract extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $rules = RuleInlandBuyContractProduct::query()->get();
        foreach ($rules as $rule) {
            $rule->price_after_discount = $rule->supplier_price -  ($rule->supplier_price * $rule->discount_percent / 100);
            $rule->save();
        }
    }
}

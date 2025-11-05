<?php

use App\Contract;
use App\Model\Sale\ServiceContract;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CalculateDeliveryAfterAnnexDiscount extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Contract::query()->whereNull('delivery_after_annex_discount')->update([
           'delivery_after_annex_discount' => DB::raw('delivery_cost + delivery_cost_extra - delivery_cost_discount')
        ]);

        ServiceContract::query()->whereNull('delivery_after_annex_discount')->update([
            'delivery_after_annex_discount' => DB::raw('delivery_cost + delivery_cost_extra - delivery_cost_discount')
        ]);
    }
}

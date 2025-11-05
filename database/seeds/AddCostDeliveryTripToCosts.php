<?php

use Illuminate\Database\Seeder;

class AddCostDeliveryTripToCosts extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $costs = new \App\Model\Accounting\Cost();
        $costs->name = 'Chi phí bốc xếp';
        $costs->en_name = 'arrange_cost';
        $costs->type = 2;
        $costs->kind_of = 1;
        $costs->status = 1;
        $costs->created_by = 13;

        $costs->save();
    }
}

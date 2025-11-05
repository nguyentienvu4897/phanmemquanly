<?php

use Illuminate\Database\Seeder;

class UpdateAccountLaixeOtherDeliveryTrip extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $accountDetails = \App\Model\Accounting\AccountDetail::query()->where(['invoiceable_type' => \App\Model\Warehouse\OtherDeliveryTripAccounting::class, 'group' => 2])->get();

        foreach ($accountDetails->groupBy('invoiceable_id') as $groups) {
            $item = $groups->where('identify_number', 3311)->first();

            $item->money_value = $groups->filter(function ($g) {
                return $g->identify_number != 3311;
            })->sum('money_value');

            $item->money_value_exchange = $groups->filter(function ($g) {
                return $g->identify_number != 3311;
            })->sum('money_value_exchange');

            $item->save();
        }
    }
}

<?php

use Illuminate\Database\Seeder;

class UpdateDeliveryTaxFromOtherDeliveryTrip extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $other_delivery_trips = \App\Model\Common\OtherDeliveryTrip::query()->whereIn('id', [143,148])->get();

        foreach ($other_delivery_trips as $other_delivery_trip) {
            $other_delivery_trip->delivery_tax = $other_delivery_trip->total_cost_transition * 8 / 100;
            $other_delivery_trip->save();
            $other_delivery_trip_accounting = \App\Model\Warehouse\OtherDeliveryTripAccounting::query()->where('other_delivery_trip_id', $other_delivery_trip->id)->first();
            $accountDetails = \App\Model\Accounting\AccountDetail::query()->where([
                'invoiceable_type' => \App\Model\Warehouse\OtherDeliveryTripAccounting::class,
                'invoiceable_id' => $other_delivery_trip_accounting->id,
            ])->get();

            foreach ($accountDetails as $accountDetail) {
                if($accountDetail->account_id == 25) {
                    $accountDetail->money_value = $other_delivery_trip->delivery_tax;
                    $accountDetail->money_value_exchange = $other_delivery_trip->delivery_tax;
                    $accountDetail->save();
                }

                if($accountDetail->account_id == 99) {
                    $accountDetail->money_value = $other_delivery_trip->total_cost_transition + $other_delivery_trip->delivery_tax;
                    $accountDetail->money_value_exchange = $other_delivery_trip->total_cost_transition + $other_delivery_trip->delivery_tax;
                    $accountDetail->save();
                }

            }
        }
    }
}

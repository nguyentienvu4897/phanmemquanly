<?php

use Illuminate\Database\Seeder;

class UpdateIsHiddenDeliveryTrip extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Model\Warehouse\DeliveryTrip::query()->where([
            'vehicle_payload_id' => 0,
            'vehicle_category_id' => 0,
        ])->update(['is_hidden' => 1]);
    }
}

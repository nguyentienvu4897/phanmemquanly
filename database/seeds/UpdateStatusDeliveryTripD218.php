<?php

use Illuminate\Database\Seeder;

class UpdateStatusDeliveryTripD218 extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // update status những chuyến xe mà có phiếu hạch toán ở trang thái đang tạo về trạng thái chờ hạch toán
        $delivery_accountings = \App\Model\Warehouse\DeliveryTripAccounting::query()
            ->with('delivery_trip')
            ->where('status', 1)->get();
        foreach ($delivery_accountings as $accounting) {
            // chuyến xe ở tt chờ hạch toán
           if($accounting->delivery_trip->status == 1) {
               $delivery_trip = $accounting->delivery_trip;
               $delivery_trip->status = 5;
               $delivery_trip->save();
           }
        }
    }
}

<?php

use App\Model\Common\PriceListValidDelivery;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class UpdateDeliveryRecipeToDeliveryTrip extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Illuminate\Support\Facades\DB::beginTransaction();
        try{
            $now = Carbon::now()->format('Y-m-d');
            $priceList = PriceListValidDelivery::query()
                ->where('company_id',1)
                ->where('date_valid_from', '<=', $now)
                ->where('date_valid_to', '>=', $now)->first();

            $deliveryTrips = \App\Model\Warehouse\DeliveryTrip::query()->whereNotNull('road_id')
                ->where('vehicle_payload_id', '!=', 0)->where('vehicle_category_id', '!=', 0)->get();

            foreach ($deliveryTrips as $deliveryTrip) {
                $priceListDeliveryVehicle = $priceList->vehicles()->where('vehicle_category_id', $deliveryTrip['vehicle_category_id'])->first();
                $priceListDeliveryVehiclePayload = $priceListDeliveryVehicle->payloads()->where('vehicle_payload_id', $deliveryTrip['vehicle_payload_id'])->first();
                $priceListDeliveryVehiclePayloadRoad = $priceListDeliveryVehiclePayload->roads()->where('road_id', $deliveryTrip['road_id'])->first();

                if ($deliveryTrip['is_two_way']) {
                    $deliveryTrip['delivery_recipe'] = $priceListDeliveryVehiclePayloadRoad ? ($priceListDeliveryVehiclePayloadRoad->cost * 2) : null;
                } else {
                    $deliveryTrip['delivery_recipe'] = $priceListDeliveryVehiclePayloadRoad ? ($priceListDeliveryVehiclePayloadRoad->cost) : null;
                }

                $deliveryTrip->save();
            }

            $otherDeliveryTrips = \App\Model\Common\OtherDeliveryTrip::query()->whereNotNull('road_id')
                ->where('vehicle_payload_id', '!=', 0)->where('vehicle_category_id', '!=', 0)->get();

            foreach ($otherDeliveryTrips as $otherDeliveryTrip) {
                $priceListDeliveryVehicle = $priceList->vehicles()->where('vehicle_category_id', $otherDeliveryTrip['vehicle_category_id'])->first();
                $priceListDeliveryVehiclePayload = $priceListDeliveryVehicle->payloads()->where('vehicle_payload_id', $otherDeliveryTrip['vehicle_payload_id'])->first();
                $priceListDeliveryVehiclePayloadRoad = $priceListDeliveryVehiclePayload->roads()->where('road_id', $otherDeliveryTrip['road_id'])->first();

                if ($otherDeliveryTrip['is_two_way']) {
                    $otherDeliveryTrip['delivery_recipe'] = $priceListDeliveryVehiclePayloadRoad ? ($priceListDeliveryVehiclePayloadRoad->cost * 2) : null;
                } else {
                    $otherDeliveryTrip['delivery_recipe'] = $priceListDeliveryVehiclePayloadRoad ? ($priceListDeliveryVehiclePayloadRoad->cost) : null;
                }

                $otherDeliveryTrip->save();
            }

            \Illuminate\Support\Facades\DB::commit();
        }catch (Exception $exception) {
            \Illuminate\Support\Facades\DB::rollBack();
            dd($exception);
        }

    }
}

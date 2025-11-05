<?php

namespace App\Model\Common;

use App\BaseModel;
use Illuminate\Database\Eloquent\Model;

class PriceListValidDeliveryVehiclePayloadRoad extends BaseModel
{
    protected $fillable = ['id', 'price_list_valid_delivery_vehicle_payload_id', 'road_id', 'km', 'cost', 'created_by','updated_by'];

    public function road() {
        return $this->belongsTo(Road::class, 'road_id');
    }

    public function priceListValidDeliveryVehiclePayload() {
        return $this->belongsTo(PriceListValidDeliveryVehiclePayload::class, 'price_list_valid_delivery_vehicle_payload_id');
    }
}

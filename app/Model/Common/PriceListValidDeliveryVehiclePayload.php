<?php

namespace App\Model\Common;

use App\BaseModel;
use Illuminate\Database\Eloquent\Model;

class PriceListValidDeliveryVehiclePayload extends BaseModel
{
    protected $fillable = ['id', 'price_list_valid_delivery_vehicle_id', 'vehicle_payload_id', 'extra_price', 'created_by','updated_by'];

    public function roads() {
        return $this->hasMany(PriceListValidDeliveryVehiclePayloadRoad::class,'price_list_valid_delivery_vehicle_payload_id');
    }

    public function payload() {
        return $this->belongsTo(VehiclePayload::class, 'vehicle_payload_id');
    }

    public function priceListValidDeliveryVehicle() {
        return $this->belongsTo(PriceListValidDeliveryVehicle::class, 'price_list_valid_delivery_vehicle_id');
    }
}

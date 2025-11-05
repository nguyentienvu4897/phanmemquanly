<?php

namespace App\Model\Common;

use App\BaseModel;
use Illuminate\Database\Eloquent\Model;

class PriceListValidDeliveryVehicle extends BaseModel
{
    protected $fillable = ['id', 'price_list_valid_delivery_id', 'vehicle_category_id', 'created_by','updated_by'];

    public function payloads() {
        return $this->hasMany(PriceListValidDeliveryVehiclePayload::class,'price_list_valid_delivery_vehicle_id');
    }

    public function vehicle() {
        return $this->belongsTo(VehicleCategory::class, 'vehicle_category_id');
    }
}

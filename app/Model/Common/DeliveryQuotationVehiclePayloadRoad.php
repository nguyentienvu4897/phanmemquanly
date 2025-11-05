<?php

namespace App\Model\Common;
use Illuminate\Database\Eloquent\Model;

class DeliveryQuotationVehiclePayloadRoad extends Model
{
    public function parent () {
        return $this->belongsTo(DeliveryQuotationVehiclePayload::class, 'parent_id', 'id');
    }

    public function road () {
        return $this->belongsTo(Road::class, 'road_id', 'id');
    }
}

<?php

namespace App\Model\Common;
use Illuminate\Database\Eloquent\Model;

class DeliveryContractVehiclePayloadRoad extends Model
{
    public function parent () {
        return $this->belongsTo('App\Model\Common\DeliveryContractVehiclePayload', 'parent_id', 'id');
    }

    public function road () {
        return $this->belongsTo('App\Model\Common\Road', 'road_id', 'id');
    }
}

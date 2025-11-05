<?php

namespace App\Model\Common;
use Illuminate\Database\Eloquent\Model;

class FinalDeliveryContractVehiclePayloadRoad extends Model
{
    public function road () {
        return $this->belongsTo('App\Model\Common\Road', 'road_id', 'id');
    }
}

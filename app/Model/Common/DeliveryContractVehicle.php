<?php

namespace App\Model\Common;
use Illuminate\Database\Eloquent\Model;

class DeliveryContractVehicle extends Model
{
    public function payloads() {
        return $this->hasMany('App\Model\Common\DeliveryContractVehiclePayload', 'parent_id', 'id');
    }

    public function vehicle_category () {
        return $this->belongsTo('App\Model\Common\VehicleCategory', 'vehicle_category_id', 'id');
    }

    public function syncPayloads($payloads, $roads) {
        foreach($payloads as $payload) {
            $p = new DeliveryContractVehiclePayload();
            $p->parent_id = $this->id;
            $p->delivery_contract_id = $this->parent_id;
            $p->vehicle_payload_id = $payload['vehicle_payload_id'];
            $p->extra_price = $payload['extra_price'];
            $p->save();
            $p->syncRoads($payload['roads'], $roads);
        }
    }

    public function selfRemove() {
        foreach($this->payloads as $p) {
            $p->selfRemove();
        }
        $this->delete();
    }
}

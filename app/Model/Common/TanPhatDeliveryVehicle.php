<?php

namespace App\Model\Common;
use Illuminate\Database\Eloquent\Model;

class TanPhatDeliveryVehicle extends Model
{
    public function payloads() {
        return $this->hasMany('App\Model\Common\TanPhatDeliveryVehiclePayload', 'parent_id', 'id');
    }

    public function vehicle_category () {
        return $this->belongsTo('App\Model\Common\VehicleCategory', 'vehicle_category_id', 'id');
    }

    public function syncPayloads($payloads, $roads) {
        foreach($payloads as $payload) {
            $p = new TanPhatDeliveryVehiclePayload();
            $p->parent_id = $this->id;
            $p->tan_phat_delivery_id = $this->parent_id;
            $p->vehicle_payload_id = $payload['vehicle_payload_id'];
            $p->driver_salary = $payload['driver_salary'];
            $p->fuel = $payload['fuel'];
            $p->depreciation = $payload['depreciation'];
            $p->bribery_cost = $payload['bribery_cost'];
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

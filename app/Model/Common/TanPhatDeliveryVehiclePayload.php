<?php

namespace App\Model\Common;
use Illuminate\Database\Eloquent\Model;

class TanPhatDeliveryVehiclePayload extends Model
{
    public function roads() {
        return $this->hasMany('App\Model\Common\TanPhatDeliveryVehiclePayloadRoad', 'parent_id', 'id');
    }

    public function vehicle_payload () {
        return $this->belongsTo('App\Model\Common\VehiclePayload', 'vehicle_payload_id', 'id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Common\TanPhatDeliveryVehicle', 'parent_id', 'id');
    }

    public function syncRoads($roads, $base_roads) {
        foreach($roads as $i => $road) {
            $r = new TanPhatDeliveryVehiclePayloadRoad();
            $r->parent_id = $this->id;
            $r->tan_phat_delivery_id = $this->tan_phat_delivery_id;
            $r->road_id = $base_roads[$i]['road_id'];
            $r->km = $base_roads[$i]['km'];
            $r->road_cost = $road['road_cost'];
            $r->vehicle_category_id = $this->parent->vehicle_category_id;
            $r->vehicle_payload_id = $this->vehicle_payload_id;
            $r->save();
        }
    }

    public function selfRemove() {
        foreach($this->roads as $r) {
            $r->delete();
        }
        $this->delete();
    }
}

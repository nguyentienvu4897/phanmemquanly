<?php

namespace App\Model\Common;
use Illuminate\Database\Eloquent\Model;

class DeliveryQuotationVehiclePayload extends Model
{
    public function roads() {
        return $this->hasMany(DeliveryQuotationVehiclePayloadRoad::class, 'parent_id', 'id');
    }

    public function vehicle_payload () {
        return $this->belongsTo(VehiclePayload::class, 'vehicle_payload_id', 'id');
    }

    public function parent () {
        return $this->belongsTo(DeliveryQuotationVehicle::class, 'parent_id', 'id');
    }

    public function syncRoads($roads, $base_roads) {
        foreach($roads as $i => $road) {
            $r = new DeliveryQuotationVehiclePayloadRoad();
            $r->parent_id = $this->id;
            $r->delivery_quotation_id = $this->delivery_quotation_id;
            $r->road_id = $base_roads[$i]['road_id'];
            $r->km = $base_roads[$i]['km'];
            $r->vehicle_category_id = $this->parent->vehicle_category_id;
            $r->vehicle_payload_id = $this->vehicle_payload_id;
            $r->save();
        }
    }
}

<?php

namespace App\Model\Common;
use Illuminate\Database\Eloquent\Model;

class DeliveryQuotationVehicle extends Model
{
    public function payloads() {
        return $this->hasMany(DeliveryQuotationVehiclePayload::class, 'parent_id', 'id');
    }

    public function vehicle_category () {
        return $this->belongsTo(VehicleCategory::class, 'vehicle_category_id', 'id');
    }

    public function syncPayloads($payloads, $roads) {
        foreach($payloads as $payload) {
            $p = new DeliveryQuotationVehiclePayload();
            $p->parent_id = $this->id;
            $p->delivery_quotation_id = $this->parent_id;
            $p->vehicle_payload_id = $payload['vehicle_payload_id'];
            $p->save();
            $p->syncRoads($payload['roads'], $roads);
        }
    }
}

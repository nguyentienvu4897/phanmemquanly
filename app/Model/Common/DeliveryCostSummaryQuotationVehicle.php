<?php

namespace App\Model\Common;
use Illuminate\Database\Eloquent\Model;

class DeliveryCostSummaryQuotationVehicle extends Model
{
    public function payloads() {
        return $this->hasMany(DeliveryCostSummaryQuotationVehiclePayload::class, 'parent_id', 'id');
    }

    public function vehicle_category () {
        return $this->belongsTo(VehicleCategory::class, 'vehicle_category_id', 'id');
    }

    public function syncPayloads($payloads, $roads) {
        foreach($payloads as $payload) {
            $p = new DeliveryCostSummaryQuotationVehiclePayload();
            $p->parent_id = $this->id;
            $p->delivery_cost_summary_id = $this->delivery_cost_summary_id;
            $p->vehicle_payload_id = $payload['vehicle_payload_id'];
            $p->extra_price = $payload['extra_price'];
            $p->save();
            $p->syncRoads($payload['roads'], $roads);
        }
    }
}

<?php

namespace App\Model\Common;
use App\BaseModel;
use Illuminate\Database\Eloquent\Model;

class DeliveryCostSummaryQuotationVehiclePayloadRoad extends BaseModel
{
    public function parent () {
        return $this->belongsTo(DeliveryCostSummaryQuotationVehiclePayload::class, 'parent_id', 'id');
    }

    public function road () {
        return $this->belongsTo(Road::class, 'road_id', 'id');
    }
}

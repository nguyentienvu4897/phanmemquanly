<?php

namespace App\Model\Tech;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Auth;
use DB;
use App\Model\Common\Road;

class MovingNormRoad extends Model
{
    public function transport_types() {
        return $this->hasMany(MovingNormRoadType::class, 'parent_id', 'id');
    }

    public function road() {
        return $this->belongsTo(Road::class, 'road_id','id');
    }

    public function syncTransportTypes($types) {
        if (!$types) return;
        foreach($types as $type) {
            $t = new MovingNormRoadType();
            $t->parent_id = $this->id;
            $t->moving_norm_id = $this->parent_id;
            $t->transport_type_id = $type['transport_type_id'];
            $t->hour = $type['hour'];
            $t->ticket_price = setDefault($type, 'ticket_price');
            $t->save();
        }
    }

}

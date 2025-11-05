<?php

namespace App\Model\Tech;

use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;
use App\Model\Common\TransportType;

class MovingNormRoadType extends Model
{
    public function transport_type() {
        return $this->belongsTo(TransportType::class, 'transport_type_id','id');
    }


    public static function getForAssignTask() {
        return MovingNormRoad::query()->from('moving_norm_road_types as mnrt')
        ->select(['mnr.road_id as road_id', 'mnrt.transport_type_id as transport_type_id', 'mnrt.hour as rate_effort'])
        ->leftJoin('moving_norm_roads as mnr', 'mnrt.parent_id', '=', 'mnr.id')
        ->get();
    }
}

<?php
namespace App\Model\Common;
use App\BaseModel;

class VehicleBrand extends BaseModel
{
    public function manufact ()
    {
        return $this->belongsTo('App\Model\Common\VehicleManufact','vehicle_manufact_id','id');
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name', 'vehicle_manufact_id'])
            ->orderBy('name', 'ASC')
            ->get();
    }
}

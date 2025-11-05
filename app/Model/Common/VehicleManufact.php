<?php
namespace App\Model\Common;
use App\BaseModel;

class VehicleManufact extends BaseModel
{
    public function brands ()
    {
        return $this->hasMany('App\Model\Common\VehicleBrand','vehicle_manufact_id','id');
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }
}

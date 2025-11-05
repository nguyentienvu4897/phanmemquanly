<?php
namespace App\Model\Common;
use App\BaseModel;

class VehicleModel extends BaseModel
{
    public function manufact ()
    {
        return $this->belongsTo('App\Model\Common\VehicleManufact','vehicle_manufact_id','id');
    }

    public function brand ()
    {
        return $this->belongsTo('App\Model\Common\VehicleBrand','vehicle_brand_id','id');
    }

    public static function getForSelect() {
        return self::where('status', 1)->with(['manufact', 'brand'])
            ->select(['id', 'name', 'vehicle_manufact_id', 'vehicle_brand_id'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public function vehicleLife() {
        return $this->hasMany('App\Model\Common\VehicleModelHasLife', 'model_id');
    }
}

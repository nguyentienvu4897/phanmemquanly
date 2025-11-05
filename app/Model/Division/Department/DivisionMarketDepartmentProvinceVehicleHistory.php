<?php

namespace App\Model\Division\Department;

use App\BaseModel;
use App\Model\Common\VehicleManufact;
use Illuminate\Database\Eloquent\Model;
use stdClass;

class DivisionMarketDepartmentProvinceVehicleHistory extends Model
{
    protected $guarded = [];

    public function vehicle()
    {
        return $this->belongsTo(VehicleManufact::class, 'vehicle_manufact_id');
    }
}

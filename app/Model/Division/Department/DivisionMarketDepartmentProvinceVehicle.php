<?php

namespace App\Model\Division\Department;

use App\BaseModel;
use App\Model\Common\VehicleManufact;
use Illuminate\Database\Eloquent\Model;
use stdClass;

class DivisionMarketDepartmentProvinceVehicle extends Model
{
    protected $guarded = [];

    public function vehicle()
    {
        return $this->belongsTo(VehicleManufact::class, 'vehicle_manufact_id');
    }

    public function marketProvince()
    {
        return $this->belongsTo(DivisionMarketDepartmentProvince::class, 'division_market_department_province_id');
    }
}

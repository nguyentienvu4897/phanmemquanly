<?php

namespace App\Model\Division\Employee;

use App\BaseModel;
use App\Model\Common\VehicleManufact;
use Illuminate\Database\Eloquent\Model;
use stdClass;

class DivisionMarketEmployeeProvinceVehicleHistory extends Model
{
    protected $guarded = [];

    public function vehicle()
    {
        return $this->belongsTo(VehicleManufact::class, 'vehicle_manufact_id');
    }
}

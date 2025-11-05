<?php

namespace App\Model\Division\Department;

use App\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

class DivisionMarketDepartmentProvinceHistory extends Model
{
    protected $guarded = [];

    public function province()
    {
        return $this->belongsTo('App\Model\Common\Province', 'province_id', 'id');
    }

    public function vehicles() {
        return $this->hasMany(DivisionMarketDepartmentProvinceVehicleHistory::class, 'division_market_department_province_id');
    }
}

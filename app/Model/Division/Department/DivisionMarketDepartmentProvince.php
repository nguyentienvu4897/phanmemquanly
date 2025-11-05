<?php

namespace App\Model\Division\Department;

use App\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

class DivisionMarketDepartmentProvince extends Model
{
    protected $guarded = [];

    public function province()
    {
        return $this->belongsTo('App\Model\Common\Province', 'province_id', 'id');
    }

    public function marketDepartment()
    {
        return $this->belongsTo(DivisionMarketDepartment::class, 'parent_id');
    }

    public function vehicles() {
        return $this->hasMany(DivisionMarketDepartmentProvinceVehicle::class, 'division_market_department_province_id');
    }
}

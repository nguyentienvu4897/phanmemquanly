<?php

namespace App\Model\Division\Employee;

use App\BaseModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

class DivisionMarketEmployeeProvinceHistory extends Model
{
    protected $guarded = [];

    public function province()
    {
        return $this->belongsTo('App\Model\Common\Province', 'province_id', 'id');
    }

    public function vehicles() {
        return $this->hasMany(DivisionMarketEmployeeProvinceVehicleHistory::class, 'parent_id');
    }
}

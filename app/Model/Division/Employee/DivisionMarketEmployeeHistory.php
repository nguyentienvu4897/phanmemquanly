<?php

namespace App\Model\Division\Employee;

use App\BaseModel;
use App\Model\Common\Province;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DivisionMarketEmployeeHistory extends BaseModel
{
    protected $guarded = [];

    public function provinces() {
        return $this->hasMany(DivisionMarketEmployeeProvinceHistory::class, 'parent_id');
    }
}

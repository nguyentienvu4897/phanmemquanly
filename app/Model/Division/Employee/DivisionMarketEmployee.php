<?php

namespace App\Model\Division\Employee;

use App\BaseModel;
use App\Model\Common\Province;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DivisionMarketEmployee extends BaseModel
{
    protected $guarded = [];

    public function provinces() {
        return $this->hasMany(DivisionMarketEmployeeProvince::class, 'parent_id');
    }

    /**
     * @return BelongsTo
     */
    public function employee()
    {
        return $this->belongsTo('App\Employee', 'employee_id', 'id');
    }
}

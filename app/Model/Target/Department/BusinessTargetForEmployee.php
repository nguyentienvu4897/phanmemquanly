<?php

namespace App\Model\Target\Department;

use App\BaseModel;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

class BusinessTargetForEmployee extends BaseModel
{
    protected $guarded = [];

    public function customers() {
        return $this->hasMany('App\Model\Target\Department\BusinessTargetForCustomer', 'business_target_for_employee_id', 'id');
    }
}

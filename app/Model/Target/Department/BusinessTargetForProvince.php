<?php

namespace App\Model\Target\Department;

use App\BaseModel;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

class BusinessTargetForProvince extends BaseModel
{
    protected $guarded = [];


    public function employee() {
        return $this->hasMany('App\Model\Target\Department\BusinessTargetForEmployee', 'business_target_for_province_id', 'id');
    }
}

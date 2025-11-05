<?php

namespace App\Model\Target;

use App\BaseModel;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

class BusinessTargetProvince extends BaseModel
{
    protected $guarded = [];
    

    public function department() {
        return $this->hasMany('App\Model\Target\BusinessTargetDepartment', 'business_target_province_id', 'id');
    }
}

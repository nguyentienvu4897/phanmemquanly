<?php

namespace App\Model\Target;

use App\BaseModel;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

class BusinessTargetDepartment extends BaseModel
{
    protected $guarded = [];
    

    public function department_detail() {
        return $this->hasMany('App\Model\Target\BusinessTargetDepartmentDetail', 'business_target_department_id', 'id');
    }
}

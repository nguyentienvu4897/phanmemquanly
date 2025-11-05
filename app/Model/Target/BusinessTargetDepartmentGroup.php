<?php

namespace App\Model\Target;

use App\BaseModel;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use stdClass;

class BusinessTargetDepartmentGroup extends BaseModel
{
    protected $guarded = [];
    

    public function province() {
        return $this->hasMany('App\Model\Target\BusinessTargetProvince', 'business_target_department_group_id', 'id');
    }
}

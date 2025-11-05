<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class PositionInventoryMember extends Model
{

    public function employee () {
        return $this->belongsTo('App\Employee', 'employee_id','id');
    }

    public function department () {
        return $this->belongsTo('App\Model\Common\Department', 'department_id','id');
    }

}

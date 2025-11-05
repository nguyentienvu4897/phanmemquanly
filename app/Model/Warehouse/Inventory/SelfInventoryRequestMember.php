<?php

namespace App\Model\Warehouse\Inventory;

use Illuminate\Database\Eloquent\Model;

class SelfInventoryRequestMember extends Model
{
    public function employee () {
        return $this->belongsTo('App\Employee', 'employee_id','id');
    }

    public function department () {
        return $this->belongsTo('App\Model\Common\Department', 'department_id','id');
    }

}

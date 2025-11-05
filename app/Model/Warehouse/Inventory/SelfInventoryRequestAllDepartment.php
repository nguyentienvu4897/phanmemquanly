<?php

namespace App\Model\Warehouse\Inventory;

use Illuminate\Database\Eloquent\Model;

class SelfInventoryRequestAllDepartment extends Model
{

    public function department () {
        return $this->belongsTo('App\Model\Common\Department', 'department_id','id');
    }

}

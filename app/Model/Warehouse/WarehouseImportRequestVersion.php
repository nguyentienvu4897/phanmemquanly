<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class WarehouseImportRequestVersion extends Model
{

    public function histories () {
        return $this->hasMany('App\Model\Warehouse\WarehouseImportRequestHistory','version_id','id');
    }

    public function user() {
        return $this->belongsTo( 'App\Employee', 'employee_id', 'id' );
    }
}

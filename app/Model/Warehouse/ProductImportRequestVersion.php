<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class ProductImportRequestVersion extends Model
{

    public function histories () {
        return $this->hasMany('App\Model\Warehouse\ProductImportRequestHistory','version_id','id');
    }

    public function user() {
        return $this->belongsTo( 'App\Employee', 'employee_id', 'id' );
    }
}

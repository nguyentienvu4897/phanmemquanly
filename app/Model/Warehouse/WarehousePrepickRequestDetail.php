<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class WarehousePrepickRequestDetail extends Model
{
    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\WarehousePrepickRequest', 'parent_id','id');
    }

    public function unit () {
        return $this->belongsTo('App\Model\Product\Unit', 'unit_id','id');
    }

    public function brand () {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id','id');
    }
}

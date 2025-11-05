<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class WarehouseExportRequestDetail extends Model
{
    public CONST HANG_HOA = 1;
    public CONST PHU_KIEN = 2;

    public function accessories () {
        return $this->hasMany('App\Model\Warehouse\WarehouseExportRequestAccessory', 'parent_id','id');
    }

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function unit () {
        return $this->belongsTo('App\Model\Product\Unit', 'unit_id','id');
    }

    public function brand () {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id','id');
    }

    public function units() {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }

    public function acc_warehouses () {
        return $this->hasMany(WarehouseExportRequestDetailAccounting::class, 'warehouse_export_request_detail_id', 'id');
    }
}

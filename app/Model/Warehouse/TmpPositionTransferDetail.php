<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class TmpPositionTransferDetail extends Model
{
    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function import_lot () {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImportLot', 'from_lot_id', 'id');
    }

    public function from_position () {
        return $this->belongsTo('App\Model\Warehouse\Position', 'from_position_id', 'id');
    }

    public function to_position () {
        return $this->belongsTo('App\Model\Warehouse\Position', 'to_position_id', 'id');
    }

    public function unit () {
        return $this->belongsTo('App\Model\Product\Unit', 'unit_id', 'id');
    }

    public function parent() {
        return $this->belongsTo('App\Model\Warehouse\PositionTransfer', 'parent_id', 'id');
    }

    public function units() {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }

}

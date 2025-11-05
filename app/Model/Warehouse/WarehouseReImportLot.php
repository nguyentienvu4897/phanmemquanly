<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class WarehouseReImportLot extends Model
{
    protected $table = 'warehouse_reimport_lots';

    public function details () {
        return $this->hasMany('App\Model\Warehouse\WarehouseReImportLotDetail', 'parent_id','id');
    }

    public function parent() {
        return $this->belongsTo('App\Model\Warehouse\WarehouseReImport', 'parent_id', 'id');
    }

    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }
}

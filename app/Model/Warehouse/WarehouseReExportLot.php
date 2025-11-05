<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class WarehouseReExportLot extends Model
{
    protected $table = 'warehouse_reexport_lots';

    public function details () {
        return $this->hasMany('App\Model\Warehouse\WarehouseReExportLotDetail', 'parent_id','id');
    }

    public function parent() {
        return $this->belongsTo('App\Model\Warehouse\WarehouseReExport', 'parent_id', 'id');
    }

    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }
}

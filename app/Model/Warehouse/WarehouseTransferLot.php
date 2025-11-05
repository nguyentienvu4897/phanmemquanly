<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class WarehouseTransferLot extends Model
{

    public function export_details () {
        return $this->hasMany('App\Model\Warehouse\WarehouseTransferLotExport', 'parent_id','id');
    }

    public function import_details () {
        return $this->hasMany('App\Model\Warehouse\WarehouseTransferLotImport', 'parent_id','id');
    }

    public function parent() {
        return $this->belongsTo('App\Model\Warehouse\WarehouseTransfer', 'parent_id', 'id');
    }

    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }
}

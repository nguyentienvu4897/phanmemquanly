<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class TmpWarehouseExportLot extends Model
{
    public function details () {
        return $this->hasMany('App\Model\Warehouse\TmpWarehouseExportLotDetail', 'parent_id','id');
    }

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function export_unit () {
        return $this->belongsTo('App\Model\Product\Unit', 'export_unit_id','id');
    }

    public function units() {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }

    // public function getArrangedAttribute() {
    //     foreach($this->details as $d) {
    //         if ($d->index) return true;
    //     }
    //     return false;
    // }
}

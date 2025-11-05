<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class TmpWarehouseImportLot extends Model
{
    public function details () {
        return $this->hasMany('App\Model\Warehouse\TmpWarehouseImportLotDetail', 'parent_id','id');
    }

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    // public function getArrangedAttribute() {
    //     foreach($this->details as $d) {
    //         if ($d->index) return true;
    //     }
    //     return false;
    // }

    public function order_import_detail ()
    {
        return $this->belongsTo(OrderImportRequestProduct::class, 'order_import_detail_id', 'id');
    }
}

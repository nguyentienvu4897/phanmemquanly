<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class ProductTransferDetail extends Model
{
    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\ProductTransfer', 'parent_id','id');
    }

}

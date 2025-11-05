<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class InventoryProduct extends Model
{

    public function positions () {
        return $this->hasMany('App\Model\Warehouse\InventoryProductPosition', 'parent_id','id');
    }

    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\Inventory', 'parent_id', 'id');
    }
}

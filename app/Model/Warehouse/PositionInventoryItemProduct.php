<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class PositionInventoryItemProduct extends Model
{

    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\PositionInventoryItem', 'parent_id', 'id');
    }

    public function companies () {
        return $this->hasMany(PositionInventoryItemProductCompany::class, 'position_inventory_item_product_id', 'id');
    }
}

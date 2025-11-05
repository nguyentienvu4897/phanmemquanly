<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class PositionInventoryItem extends Model
{

    public function products () {
        return $this->hasMany('App\Model\Warehouse\PositionInventoryItemProduct', 'parent_id','id');
    }

    public function position() {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id', 'id');
    }

    public function warehouse() {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id', 'id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\PositionInventory', 'parent_id', 'id');
    }
}

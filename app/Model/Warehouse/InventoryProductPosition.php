<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class InventoryProductPosition extends Model
{

    public function details () {
        return $this->hasMany('App\Model\Warehouse\InventoryProductPositionDetail', 'parent_id', 'id');
    }

    public function position() {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id', 'id');
    }

    public function warehouse() {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id', 'id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\InventoryProduct', 'parent_id', 'id');
    }
}

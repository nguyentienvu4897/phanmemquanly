<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class SelfInventoryProductPosition extends Model
{

    public function details () {
        return $this->hasMany(SelfInventoryProductPositionDetail::class, 'parent_id', 'id');
    }

    public function position() {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id', 'id');
    }

    public function warehouse() {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id', 'id');
    }

    public function parent () {
        return $this->belongsTo(SelfInventoryProduct::class, 'parent_id', 'id');
    }
}

<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class WarehouseTransferLotImport extends Model
{

    public function position () {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id', 'id');
    }

    public function parent() {
        return $this->belongsTo('App\Model\Warehouse\WarehouseTransferLot', 'parent_id', 'id');
    }
}

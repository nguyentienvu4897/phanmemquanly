<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class WarehouseTransferLotExport extends Model
{

    public function position () {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id', 'id');
    }

    public function import_lot () {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImportLot', 'import_lot_id', 'id');
    }

    public function parent() {
        return $this->belongsTo('App\Model\Warehouse\WarehouseTransferLot', 'parent_id', 'id');
    }
}

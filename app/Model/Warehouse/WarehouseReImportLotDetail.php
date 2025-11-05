<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class WarehouseReImportLotDetail extends Model
{
    protected $table = 'warehouse_reimport_lot_details';

    public function position () {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id', 'id');
    }

    public function import_lot () {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImportLot', 'import_lot_id', 'id');
    }

    public function lot() {
        return $this->belongsTo('App\Model\Warehouse\WarehouseReImportLot', 'parent_id', 'id');
    }
}

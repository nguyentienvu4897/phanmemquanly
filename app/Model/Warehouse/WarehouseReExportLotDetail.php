<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class WarehouseReExportLotDetail extends Model
{
    protected $table = 'warehouse_reexport_lot_details';

    public function position () {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id', 'id');
    }

    public function import_lot () {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImportLot', 'import_lot_id', 'id');
    }

    public function lot() {
        return $this->belongsTo('App\Model\Warehouse\WarehouseReExportLot', 'parent_id', 'id');
    }
}

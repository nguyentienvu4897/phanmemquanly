<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class WarehouseExportLotDetail extends Model
{
    protected $cast = ['qty' => 'integer'];

    public function position () {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id', 'id');
    }

    public function import_lot () {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImportLot', 'import_lot_id', 'id');
    }

    public function lot() {
        return $this->belongsTo('App\Model\Warehouse\WarehouseExportLot', 'parent_id', 'id');
    }

    public function parent () {
        return $this->belongsTo(WarehouseExportLot::class, 'parent_id', 'id');
    }
}

<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class WarehouseImportLotDetail extends Model
{
    protected $cast = ['qty' => 'integer'];

    public function position () {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id', 'id');
    }

    public function lot() {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImportLot', 'parent_id', 'id');
    }

    public function parent () {
        return $this->belongsTo(WarehouseImportLot::class, 'parent_id', 'id');
    }
}

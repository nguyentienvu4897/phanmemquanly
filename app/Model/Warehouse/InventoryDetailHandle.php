<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class InventoryDetailHandle extends Model
{
    public CONST XUAT = 1;
    public CONST NHAP = 2;
    public CONST DIEU_CHUYEN_DI = 3;
    public CONST DIEU_CHUYEN_DEN = 4;

    public function inventory_export () {
        return $this->belongsTo('App\Model\Warehouse\InventoryExport', 'inventory_export_id', 'id');
    }

    public function inventory_import () {
        return $this->belongsTo('App\Model\Warehouse\InventoryImport', 'inventory_import_id', 'id');
    }

    public function position_transfer () {
        return $this->belongsTo('App\Model\Warehouse\PositionTransfer', 'position_transfer_id', 'id');
    }
}

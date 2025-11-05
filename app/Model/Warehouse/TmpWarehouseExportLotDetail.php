<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class TmpWarehouseExportLotDetail extends Model
{

    public function position () {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id', 'id');
    }

    public function import_lot () {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImportLot', 'import_lot_id', 'id');
    }

    public function parent() {
        return $this->belongsTo('App\Model\Warehouse\TmpWarehouseExportLot', 'parent_id','id');
    }

    public function employee() {
        return $this->belongsTo('App\Employee', 'employee_id','id');
    }

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }
}

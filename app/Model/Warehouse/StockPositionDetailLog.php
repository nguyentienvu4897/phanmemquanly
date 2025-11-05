<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use DB;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockPositionDetailLog extends Model
{
    public CONST NHAP_THUONG = 1;
    public CONST NHAP_TON_DAU = 2;
    public CONST NHAP_DIEU_CHINH = 3;

    public function stock_position_detail ()
    {
        return $this->belongsTo(StockPositionDetail::class,'stock_position_detail_id');
    }

    public function position () {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id','id');
    }

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function lot() {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImportLot', 'import_lot_id','id');
    }
}

<?php

namespace App\Model\Warehouse\Inventory;

use App\Model\Warehouse\WarehouseImportLot;
use App\Product;
use Illuminate\Database\Eloquent\Model;

class WarehouseInventoryExportDetail extends Model
{

    public function position () {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id','id');
    }

    public function parent () {
        return $this->belongsTo(WarehouseInventoryExport::class, 'parent_id', 'id');
    }

    public function import_lot () {
        return $this->belongsTo(WarehouseImportLot::class, 'import_lot_id', 'id');
    }

    public function product () {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }


}

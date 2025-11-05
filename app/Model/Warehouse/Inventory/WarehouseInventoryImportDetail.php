<?php

namespace App\Model\Warehouse\Inventory;

use App\Model\Product\Unit;
use App\Product;
use Illuminate\Database\Eloquent\Model;

class WarehouseInventoryImportDetail extends Model
{

    protected $casts = [
        'acc_warehouses' => 'json'
    ];

    public function position () {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id','id');
    }

    public function parent () {
        return $this->belongsTo(WarehouseInventoryImport::class, 'parent_id', 'id');
    }

    public function product () {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function unit () {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }


}

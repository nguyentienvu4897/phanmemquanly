<?php

namespace App\Model\Warehouse\Inventory;

use App\Product;
use Illuminate\Database\Eloquent\Model;

class SelfInventoryRequestProduct extends Model
{

    public function acc_warehouses () {
        return $this->hasMany(SelfInventoryRequestProductAccountingWarehouse::class, 'self_inventory_request_product_id','id');
    }

    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

}

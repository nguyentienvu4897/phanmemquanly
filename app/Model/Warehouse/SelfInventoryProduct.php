<?php

namespace App\Model\Warehouse;

use App\Product;
use Illuminate\Database\Eloquent\Model;

class SelfInventoryProduct extends Model
{
    protected $casts = [
        'company_rental_qtys' => 'json'
    ];

    public function positions () {
        return $this->hasMany(SelfInventoryProductPosition::class, 'parent_id','id');
    }

    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function parent () {
        return $this->belongsTo(SelfInventory::class, 'parent_id', 'id');
    }
}

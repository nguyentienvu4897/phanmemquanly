<?php

namespace App\Model\Order;

use App\BaseModel;
use App\Product;

class ProductArrivedNotifyProduct extends BaseModel
{
    public function details() {
        return $this->hasMany(ProductArrivedNotifyProductDetail::class, 'product_arrived_notify_product_id', 'id');
    }

    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}

<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandFastDeliveryCustomerProduct extends Model
{
    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

}

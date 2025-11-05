<?php

namespace App\Model\Customers;

use Illuminate\Database\Eloquent\Model;

class WarrantyRequestProduct extends Model
{
    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }
}

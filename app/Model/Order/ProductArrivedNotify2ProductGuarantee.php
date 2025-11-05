<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class ProductArrivedNotify2ProductGuarantee extends Model
{
    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }
}

<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class ProductAllocationDetail extends Model
{
    public function employee() {
        return $this->belongsTo( 'App\Employee', 'employee_id', 'id' );
    }

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }
}

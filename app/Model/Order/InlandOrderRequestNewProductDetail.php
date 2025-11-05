<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandOrderRequestNewProductDetail extends Model
{

    public function parent () {
        return $this->belongsTo(InlandOrderRequestNewProduct::class, 'parent_id', 'id');
    }

    public function request() {
        return $this->belongsTo(InlandOrderRequestNew::class, 'inland_order_request_new_id', 'id' );
    }

    public function customer() {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id', 'id' );
    }

    public function root_detail() {
        return $this->belongsTo(RootOrderRequestProductDetail::class, 'root_order_request_product_detail_id', 'id');
    }
}

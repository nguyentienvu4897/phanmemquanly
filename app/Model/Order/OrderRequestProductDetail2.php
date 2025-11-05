<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class OrderRequestProductDetail2 extends Model
{
    protected $table = 'order_request_product_detail2';
    protected $cast = ['qty' => 'float'];

    public function parent () {
        return $this->belongsTo(OrderRequestProduct2::class, 'parent_id', 'id');
    }

    public function request() {
        return $this->belongsTo('App\Model\Order\OrderRequest2', 'order_request2_id', 'id' );
    }

    public function customer() {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id', 'id' );
    }

    public function root_detail() {
        return $this->belongsTo(RootOrderRequestProductDetail::class, 'root_order_request_product_detail_id', 'id');
    }

}

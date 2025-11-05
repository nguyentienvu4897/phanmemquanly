<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandOrderRequestProductDetail2 extends Model
{
    protected $table = 'inland_order_request_product_detail2';

    public function request() {
        return $this->belongsTo('App\Model\Order\InlandOrderRequest2', 'inland_order_request2_id', 'id' );
    }
}

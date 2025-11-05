<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class OrderSummaryProductCustomerDetail extends Model
{
    public function detail() {
        return $this->belongsTo('App\Model\Order\OrderRequestProductDetail', 'detail_id', 'id' );
    }
}

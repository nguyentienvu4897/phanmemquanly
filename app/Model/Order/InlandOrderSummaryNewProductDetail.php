<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandOrderSummaryNewProductDetail extends Model
{
    // bảng này bỏ

    public function order_request() {
        return $this->belongsTo('App\Model\Order\InlandOrderRequestNew', 'inland_order_request_new_id', 'id' );
    }

    public function customers() {
        return $this->hasMany('App\Model\Order\InlandOrderSummaryNewCustomerDetail', 'parent_id', 'id');
    }

    public function parent() {
        return $this->belongsTo('App\Model\Order\InlandOrderSummaryNewProduct', 'parent_id', 'id' );
    }
}

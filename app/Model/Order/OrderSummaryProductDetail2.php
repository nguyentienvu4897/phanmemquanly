<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class OrderSummaryProductDetail2 extends Model
{

    // bảng này bỏ
    protected $table = 'order_summary_product_detail2';

    public function order_request() {
        return $this->belongsTo('App\Model\Order\OrderRequest2', 'order_request2_id', 'id' );
    }

    public function customers() {
        return $this->hasMany('App\Model\Order\OrderSummaryProductCustomerDetail2', 'parent_id', 'id');
    }

    public function parent() {
        return $this->belongsTo('App\Model\Order\OrderSummaryProduct2', 'parent_id', 'id' );
    }
}

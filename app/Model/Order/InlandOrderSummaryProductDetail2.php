<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandOrderSummaryProductDetail2 extends Model
{
    protected $table = 'inland_order_summary_product_detail2';

    public function order_request() {
        return $this->belongsTo('App\Model\Order\InlandOrderRequest2', 'inland_order_request2_id', 'id' );
    }

    public function customers() {
        return $this->hasMany('App\Model\Order\InlandOrderSummaryProductCustomerDetail2', 'parent_id', 'id');
    }

    public function parent() {
        return $this->belongsTo('App\Model\Order\InlandOrderSummaryProduct2', 'parent_id', 'id' );
    }
}

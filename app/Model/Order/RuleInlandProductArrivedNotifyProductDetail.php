<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class RuleInlandProductArrivedNotifyProductDetail extends Model
{

    public function order_request() {
        return $this->belongsTo( 'App\Model\Order\InlandOrderRequest2', 'inland_order_request2_id', 'id' );
    }

    public function summary_detail() {
        return $this->belongsTo( 'App\Model\Order\InlandOrderSummaryProductCustomerDetail2', 'summary_detail_id', 'id' );
    }

    public function summary_product() {
        return $this->belongsTo( 'App\Model\Order\InlandOrderSummaryProduct2', 'summary_product_id', 'id' );
    }

    public function notify() {
        return $this->belongsTo( 'App\Model\Order\RuleInlandProductArrivedNotify', 'rule_inland_product_arrived_notify_id', 'id' );
    }

    public function parent() {
        return $this->belongsTo( 'App\Model\Order\RuleInlandProductArrivedNotifyProduct', 'parent_id', 'id' );
    }

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }
}

<?php

namespace App\Model\Order;

use App\Model\Sale\Customer;
use Illuminate\Database\Eloquent\Model;

class InlandOrderSummaryNewCustomerDetail extends Model
{

    public function customer() {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function detail() {
        return $this->belongsTo(InlandOrderRequestNewProductDetail::class, 'detail_id', 'id' );
    }

    public function parent() {
        return $this->belongsTo('App\Model\Order\InlandOrderSummaryNewProductDetail', 'parent_id', 'id' );
    }

    public function summary() {
        return $this->belongsTo('App\Model\Order\InlandOrderSummaryNew', 'summary_id', 'id' );
    }

    public function order_request() {
        return $this->belongsTo(InlandOrderRequestNew::class, 'inland_order_request_new_id', 'id');
    }

   
}

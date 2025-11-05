<?php

namespace App\Model\Order;

use App\Model\Sale\Customer;
use Illuminate\Database\Eloquent\Model;

class ProductArrivedNotifyProductDetail2 extends Model
{
    protected $table = "product_arrived_notify_product_detail2";

    public function notify() {
        return $this->belongsTo( 'App\Model\Order\ProductArrivedNotify2', 'product_arrived_notify2_id', 'id' );
    }

    public function parent() {
        return $this->belongsTo( 'App\Model\Order\ProductArrivedNotifyProduct2', 'parent_id', 'id' );
    }

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }

    public function order_request2 () {
        return $this->belongsTo(OrderRequest2::class, 'order_request2_id', 'id');
    }

    public function invoice_detail2 () {
        return $this->belongsTo(InvoiceProductDetail2::class, 'invoice_detail2_id', 'id');
    }

    public function order_request_detail2()
    {
        return $this->belongsTo(OrderRequestProductDetail2::class, 'order_request_detail2_id', 'id');
    }

    public function customer () {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }
}

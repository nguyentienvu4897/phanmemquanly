<?php

namespace App\Model\Order;

use App\Model\Sale\Customer;
use Illuminate\Database\Eloquent\Model;

class OrderSummaryProductCustomerDetail2 extends Model
{
    protected $table = 'order_summary_product_customer_detail2';

    public function customer() {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function detail() {
        return $this->belongsTo(OrderRequestProductDetail2::class, 'detail_id', 'id' );
    }

    public function parent() {
        return $this->belongsTo('App\Model\Order\OrderSummaryProductDetail2', 'parent_id', 'id' );
    }

    public function summary() {
        return $this->belongsTo('App\Model\Order\OrderSummary2', 'summary_id', 'id' );
    }

    public function order_request() {
        return $this->belongsTo(OrderRequest2::class, 'order_request2_id', 'id');
    }

    public function canMove() {
        return $this->status == 1 && $this->can_be_move && $this->summary->status == 1 && $this->detail->adjusted_qty > 0 && $this->detail->contract_qty == 0;
    }

    public function canCancel() {
        return $this->status == 1 && $this->summary->status == 1 && $this->detail->adjusted_qty > 0 && $this->detail->contract_qty == 0;
    }

    public function canChooseDetailToReceiveStock() {
        return $this->status == 1 && $this->summary->status == 1 && $this->detail->adjusted_qty > 0 && $this->detail->contract_qty == 0;
    }
}

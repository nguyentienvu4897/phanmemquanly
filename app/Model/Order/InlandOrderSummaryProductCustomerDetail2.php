<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandOrderSummaryProductCustomerDetail2 extends Model
{
    protected $table = 'inland_order_summary_product_customer_detail2';

    public function detail() {
        return $this->belongsTo('App\Model\Order\InlandOrderRequestProductDetail2', 'detail_id', 'id' );
    }

    public function parent() {
        return $this->belongsTo('App\Model\Order\InlandOrderSummaryProductDetail2', 'parent_id', 'id' );
    }

    public function summary() {
        return $this->belongsTo('App\Model\Order\InlandOrderSummary2', 'summary_id', 'id' );
    }

    public function canMove() {
        return $this->summary->status == 1 && $this->detail->adjusted_qty > 0 && $this->detail->contract_qty == 0;
    }
}

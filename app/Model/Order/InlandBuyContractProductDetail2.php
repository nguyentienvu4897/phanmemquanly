<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandBuyContractProductDetail2 extends Model
{
    protected $table = "inland_buy_contract_product_detail2";

    public function order_request() {
        return $this->belongsTo( 'App\Model\Order\InlandOrderRequest2', 'inland_order_request2_id', 'id' );
    }

    public function summary_detail() {
        return $this->belongsTo( 'App\Model\Order\InlandOrderSummaryProductCustomerDetail2', 'summary_detail_id', 'id' );
    }

    public function summary_product() {
        return $this->belongsTo( 'App\Model\Order\InlandOrderSummaryProduct2', 'summary_product_id', 'id' );
    }

    public function contract() {
        return $this->belongsTo( 'App\Model\Order\InlandBuyContract2', 'inland_buy_contract2_id', 'id' );
    }

    public function parent() {
        return $this->belongsTo( 'App\Model\Order\InlandBuyContractProduct2', 'parent_id', 'id' );
    }
}

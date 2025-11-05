<?php

namespace App\Model\Order;

use App\Model\Sale\Customer;
use Illuminate\Database\Eloquent\Model;

class InvoiceProductDetail2 extends Model
{
    protected $table = "invoice_product_detail2";

    public CONST NVKD = 1;
    public CONST TON_KHO = 2;
    public CONST BO_SUNG = 3;

    public function order_summary() {
        return $this->belongsTo( 'App\Model\Order\OrderSummary2', 'order_summary2_id', 'id' );
    }

    public function order_request() {
        return $this->belongsTo( 'App\Model\Order\OrderRequest2', 'order_request2_id', 'id' );
    }

    public function summary_detail() {
        return $this->belongsTo( 'App\Model\Order\OrderSummaryProductCustomerDetail2', 'summary_detail_id', 'id' );
    }

    public function summary_product() {
        return $this->belongsTo( 'App\Model\Order\OrderSummaryProduct2', 'summary_product_id', 'id' );
    }

    public function contract() {
        return $this->belongsTo( 'App\Model\Order\BuyContract2', 'buy_contract2_id', 'id' );
    }

    public function parent() {
        return $this->belongsTo(InvoiceProduct2::class, 'parent_id', 'id' );
    }

    public function canChooseDetailToReceiveStock() {
        return $this->contract->canChooseDetailToReceiveStock() && $this->arrived_qty == 0 && $this->type == self::TON_KHO;
    }

    public function customer() {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function contract_detail ()
    {
        return $this->belongsTo(BuyContractProductDetail2::class, 'buy_contract_detail2_id', 'id');
    }

    public function order_request_detail2 ()
    {
        return $this->belongsTo(OrderRequestProductDetail2::class, 'order_request_detail2_id', 'id');
    }

    public function invoice2() {
        return $this->belongsTo(Invoice2::class, 'invoice2_id', 'id');
    }


}

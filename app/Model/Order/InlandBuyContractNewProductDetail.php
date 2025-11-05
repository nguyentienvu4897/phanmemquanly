<?php

namespace App\Model\Order;

use App\Model\Sale\Customer;
use Illuminate\Database\Eloquent\Model;

class InlandBuyContractNewProductDetail extends Model
{

    public CONST NVKD = 1;
    public CONST TON_KHO = 2;

    const HUY = 0;
    const DA_DUYET = 1;


    public function order_summary() {
        return $this->belongsTo( 'App\Model\Order\InlandOrderSummaryNew', 'inland_order_summary_new_id', 'id' );
    }

    public function order_request() {
        return $this->belongsTo( 'App\Model\Order\InlandOrderRequestNew', 'inland_order_request_new_id', 'id' );
    }

    public function summary_detail() {
        return $this->belongsTo( InlandOrderSummaryNewCustomerDetail::class, 'inland_summary_detail_id', 'id' );
    }

    public function summary_product() {
        return $this->belongsTo( InlandOrderSummaryNewProduct::class, 'inland_summary_product_id', 'id' );
    }

    public function contract() {
        return $this->belongsTo( InlandBuyContractNew::class, 'inland_buy_contract_new_id', 'id' );
    }

    public function parent() {
        return $this->belongsTo( InlandBuyContractNewProduct::class, 'parent_id', 'id' );
    }

    public function inland_purchase_invoice_customer() {
        return $this->belongsTo(InlandPurchaseInvoiceProductDeliveryCustomer::class, 'inland_purchase_invoice_customer_id', 'id');
    }

    public function customer() {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function inland_order_request_detail() {
        return $this->belongsTo(InlandOrderRequestNewProductDetail::class, 'inland_order_request_new_detail_id', 'id');
    }

    public function inland_buy_contract_new() {
        return $this->belongsTo(InlandBuyContractNew::class, 'inland_buy_contract_new_id', 'id');
    }
}

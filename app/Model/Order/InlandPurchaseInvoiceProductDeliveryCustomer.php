<?php

namespace App\Model\Order;

use App\Model\Sale\Customer;
use Illuminate\Database\Eloquent\Model;

class InlandPurchaseInvoiceProductDeliveryCustomer extends Model
{

    public function order_request() {
        return $this->belongsTo(InlandOrderRequestNew::class, 'inland_order_request_new_id', 'id');
    }

    public function customer() {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function detail () {
        return $this->belongsTo(InlandOrderRequestNewProductDetail::class, 'inland_order_request_new_detail_id', 'id');
    }

    public function inland_purchase_invoice_product ()
    {
        return $this->belongsTo(InlandPurchaseInvoiceProduct::class, 'inland_pi_product_id', 'id');
    }

    public function inland_purchase_invoice()
    {
        return $this->belongsTo(InlandPurchaseInvoice::class, 'inland_purchase_invoice_id', 'id');
    }

}

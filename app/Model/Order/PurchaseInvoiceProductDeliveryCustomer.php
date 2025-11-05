<?php

namespace App\Model\Order;

use App\Model\Sale\Customer;
use Illuminate\Database\Eloquent\Model;

class PurchaseInvoiceProductDeliveryCustomer extends Model
{
    protected $table = 'purchase_invoice_product_delivery_customers';

    public function order_request() {
        return $this->belongsTo(OrderRequest2::class, 'order_request2_id', 'id');
    }

    public function customer() {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function detail () {
        return $this->belongsTo(OrderRequestProductDetail2::class, 'order_request_detail2_id', 'id');
    }

    public function purchase_invoice() {
        return $this->belongsTo(PurchaseInvoice::class, 'purchase_invoice_id', 'id');
    }

    public function purchase_invoice_product ()
    {
        return $this->belongsTo(PurchaseInvoiceProduct::class, 'pi_product_id', 'id');
    }

}

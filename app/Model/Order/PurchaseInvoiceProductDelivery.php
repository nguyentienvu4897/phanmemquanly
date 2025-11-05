<?php

namespace App\Model\Order;

use Illuminate\Database\Eloquent\Model;

class PurchaseInvoiceProductDelivery extends Model
{
    protected $table = 'purchase_invoice_product_deliveries';

    public function customers(){
        return $this->hasMany(PurchaseInvoiceProductDeliveryCustomer::class, 'pi_product_delivery_id', 'id');
    }


}


<?php

namespace App\Model\Order;

use Illuminate\Database\Eloquent\Model;

class InlandPurchaseInvoiceProductDelivery extends Model
{

    public function customers(){
        return $this->hasMany(InlandPurchaseInvoiceProductDeliveryCustomer::class, 'inland_pi_product_delivery_id', 'id');
    }


}


<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandFastDeliveryCustomer extends Model
{

    public function customer() {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function products() {
        return $this->hasMany(InlandFastDeliveryCustomerProduct::class, 'inland_fast_delivery_customer_id', 'id');
    }

}

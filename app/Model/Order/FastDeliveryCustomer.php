<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class FastDeliveryCustomer extends Model
{

    public function customer() {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function products() {
        return $this->hasMany(FastDeliveryCustomerProduct::class, 'fast_delivery_customer_id', 'id');
    }

}

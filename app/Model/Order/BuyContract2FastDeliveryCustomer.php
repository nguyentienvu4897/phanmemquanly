<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class BuyContract2FastDeliveryCustomer extends Model
{
    public function products() {
        return $this->hasMany(BuyContract2FastDeliveryCustomerProduct::class, 'buy_contract2_fast_delivery_customer_id', 'id');
    }
}

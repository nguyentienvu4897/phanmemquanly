<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class BuyContract2FastDelivery extends Model
{
    public function customers() {
        return $this->hasMany(BuyContract2FastDeliveryCustomer::class, 'buy_contract2_fast_delivery_id', 'id');
    }
}

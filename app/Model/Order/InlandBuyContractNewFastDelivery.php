<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandBuyContractNewFastDelivery extends Model
{
    public function customers() {
        return $this->hasMany(InlandBuyContractNewFastDeliveryCustomer::class, 'inland_buy_contract_new_fast_delivery_id', 'id');
    }
}

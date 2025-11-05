<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandBuyContractNewFastDeliveryCustomer extends Model
{
    public function products() {
        return $this->hasMany(InlandBuyContractNewFastDeliveryCustomerProduct::class, 'inland_buy_contract_new_fast_delivery_customer_id', 'id');
    }
}

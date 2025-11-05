<?php

namespace App\Model\Order;

use App\Model\Sale\Customer;
use Illuminate\Database\Eloquent\Model;

class InlandProductArrivedNewProductDetail extends Model
{

    public function order_request() {
        return $this->belongsTo(InlandOrderRequestNew::class, 'inland_order_request_new_id', 'id' );
    }

    public function contract() {
        return $this->belongsTo(InlandBuyContractNew::class, 'inland_buy_contract_new', 'id' );
    }

    public function customer() {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function contract_detail ()
    {
        return $this->belongsTo(InlandBuyContractNewProductDetail::class, 'inland_buy_contract_new_detail_id', 'id');
    }

    public function inland_product_arrived_new() {
        return $this->belongsTo(InlandProductArrivedNew::class, 'inland_product_arrived_new_id', 'id');
    }

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }



}

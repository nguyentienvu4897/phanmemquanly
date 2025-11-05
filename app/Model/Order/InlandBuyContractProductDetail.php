<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandBuyContractProductDetail extends Model
{
    public function buyer_group() {
        return $this->belongsTo('App\Model\Order\InlandOrderRequestProductBuyerGroup', 'buyer_group_id', 'id' );
    }

    public function contract_product() {
        return $this->belongsTo(InlandBuyContractProduct::class, 'contract_product_id', 'id' );
    }
}

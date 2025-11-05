<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandBuyContractProduct extends Model
{
    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id' );
    }

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function contract() {
        return $this->belongsTo(InlandBuyContract::class, 'parent_id', 'id');
    }

    public function details() {
        return $this->hasMany('App\Model\Order\InlandBuyContractProductDetail', 'contract_product_id', 'id');
    }
}

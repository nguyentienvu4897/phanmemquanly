<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;
use Auth;

class InlandOrderRequestProductBuyer extends Model
{
    public function product() {
        return $this->belongsTo('App\Model\Order\InlandOrderRequestProduct', 'request_product_id', 'id');
    }

    public function buyer() {
        return $this->belongsTo( 'App\Employee', 'buyer_id', 'id' );
    }

    public function buyer_group() {
        return $this->belongsTo('App\Model\Order\InlandOrderRequestProductBuyerGroup', 'buyer_group_id', 'id');
    }

    public function isConflictWith($product) {
        return $this->product->product_id == $product->product->product_id && ($this->product->supplier_price != $product->product->supplier_price && $this->product->unit_id == $product->product->unit_id);
    }
}

<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class DeliveryCostAskingRequestCustomerProduct extends Model
{

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

	public function units() {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }

}

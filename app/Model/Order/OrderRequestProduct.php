<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class OrderRequestProduct extends Model
{
    public function customers() {
        return $this->hasMany('App\Model\Order\OrderRequestProductDetail', 'parent_id', 'id');
    }

    public function manufacture() {
        return $this->belongsTo( 'App\Model\Product\Manufacture', 'manufacture_id', 'id' );
    }

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function model() {
        return $this->belongsTo( 'App\Model\Product\ProductModel', 'model_id', 'id' );
    }

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }

    public function order_request() {
        return $this->belongsTo('App\Model\Order\OrderRequest', 'parent_id', 'id');
    }
}

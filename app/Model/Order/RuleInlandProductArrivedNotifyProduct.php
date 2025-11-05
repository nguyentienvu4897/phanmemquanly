<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class RuleInlandProductArrivedNotifyProduct extends Model
{

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function model() {
        return $this->belongsTo( 'App\Model\Product\ProductModel', 'model_id', 'id' );
    }

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }

    public function details() {
        return $this->hasMany('App\Model\Order\RuleInlandProductArrivedNotifyProductDetail', 'parent_id', 'id');
    }
}

<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class BorrowSellProduct extends Model
{

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\BorrowSell', 'parent_id','id');
    }

    public function details () {
        return $this->hasMany('App\Model\Warehouse\BorrowSellProductDetail', 'parent_id','id');
    }

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function objectable () {
        return $this->morphTo('objectable');
    }

    public function contract_promotion () {
        return $this->belongsTo('App\Model\Sale\ContractPromotion', 'contract_promotion_id','id');
    }

    public function unit () {
        return $this->belongsTo('App\Model\Product\Unit', 'unit_id','id');
    }

    public function brand () {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id','id');
    }

    public function model() {
        return $this->belongsTo( 'App\Model\Product\ProductModel', 'model_id', 'id' );
    }
}

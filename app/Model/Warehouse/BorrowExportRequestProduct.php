<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class BorrowExportRequestProduct extends Model
{

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\BorrowExportRequest', 'parent_id','id');
    }

    public function details () {
        return $this->hasMany('App\Model\Warehouse\BorrowExportRequestProductDetail', 'parent_id','id');
    }

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function contract_product () {
        return $this->belongsTo('App\Model\Sale\ContractProduct', 'contract_product_id','id');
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

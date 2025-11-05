<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class ProductExportRequestAccessory extends Model
{

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\ProductExportrequestDetail', 'parent_id','id');
    }

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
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

    public function units() {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }
}

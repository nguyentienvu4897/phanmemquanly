<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class SplitExportRequestProduct extends Model
{

    public function recipe_products () {
        return $this->hasMany('App\Model\Warehouse\SplitExportRequestProductRecipe', 'parent_id','id');
    }

    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

    public function units() {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }
}

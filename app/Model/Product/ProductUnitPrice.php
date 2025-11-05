<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;
use Auth;

class ProductUnitPrice extends Model {
    public function expected_prices() {
        return $this->hasMany('App\Model\Product\ProductExpectedPrice', 'unit_price_id', 'id');
    }

    public function product_unit() {
        return $this->belongsTo('App\Model\Product\ProductUnit', 'product_unit_id', 'id' );
    }

    public function price_type() {
        return $this->belongsTo('App\Model\Product\PriceType', 'price_type_id', 'id' );
    }
}

<?php

namespace App\Model\Product;

use App\BaseModel;
use Auth;

class ProductExpectedPrice extends BaseModel {
    public function unit_price() {
        return $this->belongsTo( 'App\Model\Product\ProductUnitPrice', 'unit_price_id', 'id' );
    }
}

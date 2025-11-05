<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;
use Auth;

class TmpProductUnit extends Model {

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function prices() {
        return $this->hasMany('App\Model\Product\TmpProductUnitPrice', 'tmp_product_unit_id', 'id');
    }
}

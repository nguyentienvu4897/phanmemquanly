<?php

namespace App\Model\Product;

use App\Model\ProductI\Unit2;
use App\Model\ProductInfo\PIUnit;
use App\ProductInfo;
use Illuminate\Database\Eloquent\Model;
use Auth;

class ProductInfoUnit extends Model {

    public function product() {
        return $this->belongsTo( ProductInfo::class, 'product_info_id', 'id' );
    }

    public function unit() {
        return $this->belongsTo( PIUnit::class, 'unit_id', 'id' );
    }

    public function prices() {
        return $this->hasMany('App\Model\Product\ProductUnitPrice', 'product_unit_id', 'id');
    }
}

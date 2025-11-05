<?php

namespace App\Model\Sale;
use Illuminate\Database\Eloquent\Model;

class ServiceQuotationItemProduct extends BaseQuotationProduct
{
    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function brand() {
        return $this->belongsTo( 'App\Model\Product\Brand', 'brand_id', 'id' );
    }

    public function origin() {
        return $this->belongsTo( 'App\Model\Product\Origin', 'origin_id', 'id' );
    }
}

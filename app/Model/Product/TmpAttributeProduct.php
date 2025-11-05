<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;

class TmpAttributeProduct extends Model
{
    public function attribute() {
        return $this->belongsTo( 'App\Model\Product\Attribute', 'attribute_id', 'id' );
    }

    public function unittech() {
        return $this->belongsTo( 'App\Model\Product\Unittech', 'unittech_id', 'id' );
    }
}

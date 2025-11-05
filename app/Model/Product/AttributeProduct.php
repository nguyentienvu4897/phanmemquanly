<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;

class AttributeProduct extends BaseModel
{
    protected $fillable = [
        'product_id', 'attribute_id', 'unittech_id', 'value', 'created_by', 'updated_by', 'need_print'
    ];

    public function attribute() {
        return $this->belongsTo( 'App\Model\Product\Attribute', 'attribute_id', 'id' );
    }

    public function unittech() {
        return $this->belongsTo( 'App\Model\Product\Unittech', 'unittech_id', 'id' );
    }
}

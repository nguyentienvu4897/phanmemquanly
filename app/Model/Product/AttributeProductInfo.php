<?php

namespace App\Model\Product;

use App\Model\ProductInfo\PIAttribute;
use App\Model\ProductInfo\PIUnittech;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;

class AttributeProductInfo extends BaseModel
{
    protected $fillable = [
        'product_info_id', 'attribute_id', 'unittech_id', 'value', 'created_by', 'updated_by', 'need_print'
    ];

    public function attribute() {
        return $this->belongsTo( PIAttribute::class, 'attribute_id', 'id' );
    }

    public function unittech() {
        return $this->belongsTo( PIUnittech::class, 'unittech_id', 'id' );
    }
}

<?php

namespace App\Model\Warehouse;
use Illuminate\Database\Eloquent\Model;

class CustomDeclarationProductDetail extends Model
{
    protected $fillable = [
        
    ];

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function model() {
        return $this->belongsTo( 'App\Model\Product\ProductModel', 'model_id', 'id' );
    }

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }

}

<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;

class RecipeProduct extends Model
{
    protected $table = 'recipe_products';

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }
}

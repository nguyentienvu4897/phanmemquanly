<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;

class RecipeProductInfo extends Model
{
    protected $table = 'recipe_product_infos';

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }
}

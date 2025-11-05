<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;

class TmpProductPrice extends Model
{
    protected $fillable = [
        'id', 'status', 'coefficient', 'recipe_price', 'price', 'product_id', 'launch_date', 'price_type', 'sale_max_percent', 'created_by', 'updated_by'
    ];
}

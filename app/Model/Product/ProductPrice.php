<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;

class ProductPrice extends BaseModel
{
    protected $fillable = [
        'id', 'status', 'coefficient', 'recipe_price', 'price', 'product_id', 'launch_date', 'price_type', 'sale_max_percent', 'created_by', 'updated_by'
    ];
}

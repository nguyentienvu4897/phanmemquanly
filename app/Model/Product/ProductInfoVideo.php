<?php

namespace App\Model\Product;

use App\BaseModel;

class ProductInfoVideo extends BaseModel
{
    protected $fillable = [
        'product_id', 'name', 'status', 'url', 'created_by', 'position'
    ];
}

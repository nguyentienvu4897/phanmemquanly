<?php

namespace App\Model\Product;

use App\BaseModel;

class ProductVideo extends BaseModel
{
    protected $fillable = [
        'product_id', 'name', 'status', 'url', 'created_by', 'position'
    ];
}

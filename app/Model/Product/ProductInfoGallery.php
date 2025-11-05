<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;

class ProductInfoGallery extends Model
{
    protected $fillable = [
        'product_info_id', 'name', 'status', 'url', 'created_by'
    ];
}

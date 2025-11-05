<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;

class ProductGallery extends Model
{
    protected $fillable = [
        'product_id', 'name', 'status', 'url', 'created_by'
    ];
}

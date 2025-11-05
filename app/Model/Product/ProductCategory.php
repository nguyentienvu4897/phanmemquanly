<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;
use App\BasePivot;

class ProductCategory extends BasePivot
{
    protected $table = 'product_categories';
}

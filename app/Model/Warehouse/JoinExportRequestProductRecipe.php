<?php

namespace App\Model\Warehouse;

use App\Product;
use Illuminate\Database\Eloquent\Model;

class JoinExportRequestProductRecipe extends Model
{
    public function product ()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}

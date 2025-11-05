<?php

namespace App\Model\Sale\Firm\Design;

use App\Product;
use Illuminate\Database\Eloquent\Model;
use DB;

class ManufactureRequirementProduct extends Model
{
    public function product ()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function units()
    {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }
}

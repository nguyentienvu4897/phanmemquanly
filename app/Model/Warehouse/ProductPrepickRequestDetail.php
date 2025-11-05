<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class ProductPrepickRequestDetail extends Model
{
    protected $cast = ['quantity' => 'integer', 'max_qty' => 'integer'];

    public function unit () {
        return $this->belongsTo('App\Model\Product\Unit', 'unit_id','id');
    }

    public function brand () {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id','id');
    }

	public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }
}

<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class PrepickCancelRequestDetail extends Model
{

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function brand () {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id','id');
    }

    public function model () {
        return $this->belongsTo('App\Model\Product\ProductModel', 'model_id','id');
    }
}

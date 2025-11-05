<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class ProductImportDirectTransferProduct extends Model
{
    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }

    public function units() {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }
}

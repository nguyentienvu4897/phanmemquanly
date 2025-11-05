<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;

class ProductHasRepairAccessory extends Model
{
    protected $table = 'product_has_repair_accessories';

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }
}

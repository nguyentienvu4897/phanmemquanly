<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;

class ProductInfoHasInstallAccessory extends Model
{
    protected $table = 'product_info_has_install_accessories';

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }
}

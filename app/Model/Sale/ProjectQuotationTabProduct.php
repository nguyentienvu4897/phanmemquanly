<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;

class ProjectQuotationTabProduct extends BaseQuotationProduct
{
    public function real_product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

    public function tmp_product() {
        return $this->belongsTo('App\Model\Product\TmpProduct', 'tmp_product_id', 'id');
    }

    public function getProductAttribute($value) {
        if ($this->real_product) return $this->real_product;
        if ($this->tmp_product) return $this->tmp_product;
    }
}

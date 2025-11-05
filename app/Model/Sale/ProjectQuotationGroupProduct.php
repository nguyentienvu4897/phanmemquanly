<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;
use App\Model\Product\ProductUnit;
use App\Model\Product\TmpProductUnit;

class ProjectQuotationGroupProduct extends BaseQuotationProduct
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

	public function getCostPriceAttribute() {
		if ($this->product_id) {
			$product_unit = ProductUnit::where('product_id', $this->product_id)->where('unit_id', $this->unit_id)->firstOrFail();
			return $product_unit->cost_price;
		} else {
			$product_unit = TmpProductUnit::where('product_id', $this->tmp_product_id)->where('unit_id', $this->unit_id)->firstOrFail();
			return $product_unit->cost_price;
		}
    }
}

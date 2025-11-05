<?php

namespace App\Model\Sale\ProjectAnalysis;

use App\Model\Sale\BaseQuotationProduct;
use App\Model\Product\ProductUnit;
use App\Model\Product\TmpProductUnit;

class ProjectAnalysisGroupProduct extends BaseQuotationProduct
{
    protected $fillable = [
        'parent_id',
        'project_analysis_id',
        'product_id',
        'product_name',
        'code',
        'tmp_product_id',
        'model_id',
        'model_name',
        'brand_id',
        'brand_name',
        'origin_id',
        'origin_name',
        'product_attributes',
        'extend_attributes',
        'standard_accessories',
        'unit_id',
        'unit_name',
        'unit_coefficient',
        'avatar',
        'guarantee',
        'guarantee_type',
        'sale_max_percent',
        'qty',
        'price',
        'import_price',
        'total_cost',
        'extra_cost',
        'cost_after_extra',
        'price_with_extra'
    ];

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

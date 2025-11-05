<?php

namespace App\Model\Sale\Firm\Quotation;

use App\Model\Product\TmpProduct;
use App\Model\Sale\BaseQuotationProduct;
use App\Model\Product\ProductUnit;
use App\Model\Product\TmpProductUnit;
use App\Product;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FirmQuotationGroupProduct extends BaseQuotationProduct
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'product_id',
        'tmp_product_id',
        'product_name',
        'code',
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
        'note',
        'guarantee',
        'guarantee_type',
        'quantity',
        'price',
        'total_cost'
    ];

    /**
     * @return BelongsTo
     */
    public function real_product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function tmp_product(): BelongsTo
    {
        return $this->belongsTo(TmpProduct::class, 'tmp_product_id', 'id');
    }

    /**
     * @return mixed|void
     */
    public function getProductAttribute() {
        return $this->real_product ?: $this->tmp_product;
    }

    /**
     * @return mixed
     */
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

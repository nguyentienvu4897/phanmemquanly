<?php

namespace App\Model\Sale;

use App\Model\Product\TmpProduct;
use App\Model\Product\Unit;
use App\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectQuotationTab extends Model
{
    /**
     * @return HasMany
     */
    public function products()
    {
        return $this->hasMany(ProjectQuotationTabProduct::class, 'parent_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function parent()
    {
        return $this->belongsTo(ProjectQuotation::class, 'parent_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function quotation_template()
    {
        return $this->belongsTo(QuotationTemplate::class, 'quotation_template_id', 'id');
    }

    /**
     * @param $products
     */
    public function syncProducts($products)
    {
        if ($products) {
            foreach ($products as $pro) {
                $p = new ProjectQuotationTabProduct();
                $p->parent_id = $this->id;
                $p->project_quotation_id = $this->parent_id;

                if (isset($pro['product_id'])) {
                    $product = Product::find($pro['product_id']);
                } else {
                    if (isset($pro['tmp_product_id'])) {
                        $product = TmpProduct::find($pro['tmp_product_id']);
                    }
                }

                $product_attributes = $product->attribute_product;

                $unit = Unit::findOrFail($pro['unit_id']);

                $p->product_id = setDefault($pro, 'product_id');
                $p->tmp_product_id = setDefault($pro, 'tmp_product_id');
                $p->product_name = $product->name;
                $p->model_name = $product->model->name;
                $p->model_id = $product->model_id;
                $p->product_attributes = isset($product_attributes) ? json_encode($product_attributes) : null;
                $p->extend_attributes = $product->product_attributes;
                $p->standard_accessories = $product->standard_accessories;
                $p->unit_id = $unit->id;
                $p->unit_name = $unit->name;
                $p->qty = $pro['qty'];
                $p->note = $pro['note'] ?? null;
                $p->avatar = $product->avatar ?? '/images/noimage.png';
                $p->code = $product->code;
                $p->brand_id = $product->brand_id;
                $p->brand_name = $product->brand->name;
                $p->origin_id = $product->origin_id;
                $p->origin_name = $product->origin->name;
                $p->guarantee = $product->guarantee;
                $p->guarantee_type = $product->guarantee_type;

                if ($p->product_id) {
                    $p->unit_coefficient = Product::getUnitCoefficient($p->product_id, $p->unit_id);
                    $p->sale_max_percent = Product::getPriceByUnitAndType($p->product_id, $p->unit_id,
                        $this->parent->price_type)->sale_max_percent;
                } else {
                    $p->unit_coefficient = TmpProduct::getUnitCoefficient($p->tmp_product_id, $p->unit_id);
                    $p->sale_max_percent = TmpProduct::getPriceByUnitAndType($p->tmp_product_id, $p->unit_id,
                        $this->parent->price_type)->sale_max_percent;
                }

                $p->price = $pro['price'];
                $p->total_cost = $p->price * $p->qty;
                $p->extra_cost = $pro['extra_cost'];
                $p->cost_after_extra = $p->total_cost + $p->extra_cost;
                $p->price_with_extra = round($p->cost_after_extra / $p->qty);
                $p->save();
            }
        }
    }
}

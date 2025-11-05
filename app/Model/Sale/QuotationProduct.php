<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;

class QuotationProduct extends BaseQuotationProduct
{

    protected $fillable = [
        'id', 'quotation_id', 'product_name', 'model', 'product_attributes', 'unit_id', 'quantity', 'price', 'total_amount', 'sale_percent', 'sale_amount',
        'amount_after_sale', 'product_id', 'tmp_product_id', 'extra_cost', 'note', 'warning_price', 'created_by', 'sale_max_percent', 'extend_attributes', 'guarantee', 'guarantee_type'
    ];

    public function manufacture() {
        return $this->belongsTo( 'App\Model\Product\Manufacture', 'manufacture_id', 'id' );
    }

    public function real_product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

    public function tmp_product() {
        return $this->belongsTo('App\Model\Product\TmpProduct', 'tmp_product_id', 'id');
    }

    public function promo_campaign () {
        return $this->belongsTo('App\Model\Sale\PromoCampaign', 'promo_campaign_id','id');
    }

    public function calculated_promo () {
        return $this->hasMany('App\Model\Sale\QuotationProductPromoGroup', 'parent_id','id');
    }

    public function getProductAttribute($value) {
        if ($this->real_product) return $this->real_product;
        if ($this->tmp_product) return $this->tmp_product;
    }

    public function getDataForTmpProductChange($quotation) {
        $product = $this->product;
        if ($this->tmp_product_id && $this->tmp_product->product) {
            $result = $this->tmp_product->product->data;
            $result['root_tmp_product'] = $product->data;
            $result['root_tmp_product']['tmp_price'] = $this->price;
            $result['root_tmp_product']['tmp_unit'] = $this->unit;
        } else $result = $product->data;
        foreach ($this->toArray() as $key => $value) {
            if (!isset($result[$key])) $result[$key] = $value;
        }
        return $result;
    }

    public function getCanRetailAttribute() {
        if ($this->tmp_product_id) return false;
        return $this->real_product->can_retail;
    }

    public function syncPromoGroups($groups) {
        foreach($groups as $group) {
            $g = new QuotationProductPromoGroup();
            $g->parent_id = $this->id;
            $g->quotation_id = $this->quotation_id;
            $g->promo_campaign_id = $this->promo_campaign_id;
            $g->promo_group_id = $group['promo_group_id'];
            $g->selected_option = $group['selected_option'];
            $g->save();
            $g->syncPromoOptions($group['options']);
        }
    }
}

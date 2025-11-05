<?php

namespace App\Model\Sale\Firm\Quotation;

use Illuminate\Database\Eloquent\Model;
use App\Model\Sale\ComboCampaignCheckpointGroupOptionProduct;
use DB;

class FirmQuotationComboGroupOption extends Model
{
    public function products () {
        return $this->hasMany('App\Model\Sale\Firm\Quotation\FirmQuotationComboGroupOptionProduct', 'parent_id','id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Sale\Firm\Quotation\FirmQuotationComboGroup', 'parent_id','id');
    }

    public function syncComboProducts($products) {
        foreach($products as $pro) {
            $combo_product = ComboCampaignCheckpointGroupOptionProduct::findOrFail($pro['combo_option_product_id']);
            $p = new FirmQuotationComboGroupOptionProduct();
            $p->parent_id = $this->id;
            $p->firm_quotation_id = $this->firm_quotation_id;
            $p->combo_campaign_id = $this->parent->combo_campaign_id;
            $p->combo_option_product_id = $pro['combo_option_product_id'];
            $p->product_id = $combo_product->product_id;
            $p->product_name = $combo_product->product_name;
            $p->model_id = $combo_product->model_id;
            $p->model_name = $combo_product->model_name;
            $p->code = $combo_product->code;
            $p->qty = $pro['qty'];
            $p->take_qty = $pro['take_qty'];
            $p->max_take_qty = $pro['max_take_qty'];
            $p->unit_id = $combo_product->unit_id;
            $p->unit_name = $combo_product->unit_name;
            $p->unit_coefficient = $combo_product->unit_coefficient;
            $p->base_unit_qty = $p->qty * $p->unit_coefficient;
            $p->save();
        }
    }
}
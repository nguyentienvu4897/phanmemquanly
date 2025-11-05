<?php

namespace App\Model\Sale\Firm\Quotation;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Product;

class FirmQuotationCombo extends Model
{
    public function calculated_combo () {
        return $this->hasMany('App\Model\Sale\Firm\Quotation\FirmQuotationComboGroup', 'parent_id','id');
    }

    public function groups () {
        return $this->hasMany('App\Model\Sale\Firm\Quotation\FirmQuotationComboGroup', 'parent_id','id');
    }

    public function products () {
        return $this->hasMany('App\Model\Sale\Firm\Quotation\FirmQuotationComboProduct', 'parent_id','id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Sale\Firm\Quotation\FirmQuotation', 'parent_id','id');
    }

    public function combo_campaign () {
        return $this->belongsTo('App\Model\Sale\ComboCampaign', 'combo_campaign_id','id');
    }

    public function syncComboGroups($groups) {
        foreach($groups as $group) {
            $g = new FirmQuotationComboGroup();
            $g->parent_id = $this->id;
            $g->firm_quotation_id = $this->parent_id;
            $g->combo_campaign_id = $this->combo_campaign_id;
            $g->combo_group_id = $group['combo_group_id'];
            $g->save();
            $g->syncComboOptions($group['options']);
        }
    }

    public function syncComboProducts($products) {
        foreach($products as $pro) {
            $product = Product::findOrFail($pro['product_id']);
            $p = new FirmQuotationComboProduct();
            $p->parent_id = $this->id;
            $p->firm_quotation_id = $this->parent_id;
            $p->product_id = $pro['product_id'];
            $p->product_name = $product->name;
            $p->model_id = $product->model_id;
            $p->model_name = $product->model->name;
            $p->code = $product->code;
            $p->qty = $pro['qty'];
            $p->save();
        }
    }
}
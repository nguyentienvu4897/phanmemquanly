<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;
use App\Model\Sale\PromoCampaignProductCheckpointGroupOption;
use DB;

class QuotationProductPromoGroup extends Model
{
    public function options () {
        return $this->hasMany('App\Model\Sale\QuotationProductPromoGroupOption', 'parent_id','id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Sale\QuotationProduct', 'parent_id','id');
    }

    public function syncPromoOptions($options) {
        foreach($options as $option) {
            $promo_option = PromoCampaignProductCheckpointGroupOption::findOrFail($option['promo_option_id']);
            $o = new QuotationProductPromoGroupOption();
            $o->parent_id = $this->id;
            $o->quotation_id = $this->quotation_id;
            $o->promo_campaign_id = $this->promo_campaign_id;
            $o->promo_option_id = $option['promo_option_id'];
            $o->is_selected = $this->selected_option == $o->promo_option_id;
            $o->product_id = $promo_option->product_id;
            $o->product_name = $promo_option->product_name;
            $o->model_id = $promo_option->model_id;
            $o->model_name = $promo_option->model_name;
            $o->code = $promo_option->code;
            $o->qty = $option['qty'];
            $o->unit_id = $promo_option->unit_id;
            $o->unit_name = $promo_option->unit_name;
            $o->unit_coefficient = $promo_option->unit_coefficient;
            $o->base_unit_qty = $o->qty * $o->unit_coefficient;
            $o->save();
        }
    }
}

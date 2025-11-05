<?php

namespace App\Model\Sale\Firm\Quotation;

use Illuminate\Database\Eloquent\Model;
use App\Model\Sale\ComboCampaignCheckpointGroupOption;
use DB;

class FirmQuotationComboGroup extends Model
{
    public function options () {
        return $this->hasMany('App\Model\Sale\Firm\Quotation\FirmQuotationComboGroupOption', 'parent_id','id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Sale\QuotationCombo', 'parent_id','id');
    }

    public function syncComboOptions($options) {
        foreach($options as $option) {
            $o = new FirmQuotationComboGroupOption();
            $o->parent_id = $this->id;
            $o->firm_quotation_id = $this->firm_quotation_id;
            $o->combo_option_id = $option['combo_option_id'];
            $o->select_qty = $option['select_qty'];
            $o->save();

            $o->syncComboProducts($option['products']);
        }
    }
}
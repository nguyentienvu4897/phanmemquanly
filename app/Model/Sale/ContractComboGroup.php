<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;
use App\Model\Sale\ComboCampaignCheckpointGroupOption;
use DB;

class ContractComboGroup extends Model
{
    public function options () {
        return $this->hasMany('App\Model\Sale\ContractComboGroupOption', 'parent_id','id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Sale\ContractCombo', 'parent_id','id');
    }

    public function syncComboOptions($options) {
        foreach($options as $option) {
            $o = new ContractComboGroupOption();
            $o->parent_id = $this->id;
            $o->contract_id = $this->contract_id;
            $o->combo_option_id = $option['combo_option_id'];
            $o->is_selected = $this->selected_option == $o->combo_option_id;
            $o->save();

            $o->syncComboProducts($option['products']);
        }
    }
}

<?php

namespace App\Model\Sale\Firm\Contract;

use Illuminate\Database\Eloquent\Model;
use App\Model\Sale\ComboCampaignCheckpointGroupOption;
use DB;

class FirmContractComboGroup extends Model
{
    public function options () {
        return $this->hasMany('App\Model\Sale\Firm\Contract\FirmContractComboGroupOption', 'parent_id','id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Sale\ContractCombo', 'parent_id','id');
    }

    public function syncComboOptions($options) {
        foreach($options as $option) {
            $o = new FirmContractComboGroupOption();
            $o->parent_id = $this->id;
            $o->firm_contract_id = $this->firm_contract_id;
            $o->combo_option_id = $option['combo_option_id'];
            $o->select_qty = $option['select_qty'];
            $o->save();

            $o->syncComboProducts($option['products']);
        }
    }
}
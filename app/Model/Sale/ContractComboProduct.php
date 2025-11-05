<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;
use App\Model\Sale\PromoCampaignProductCheckpointGroupOption;
use DB;

class ContractComboProduct extends Model
{
    public function parent () {
        return $this->belongsTo('App\Model\Sale\ContractCombo', 'parent_id','id');
    }
}

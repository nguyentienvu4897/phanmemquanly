<?php

namespace App\Model\Sale\Firm\Contract;

use Illuminate\Database\Eloquent\Model;
use App\Model\Sale\PromoCampaignProductCheckpointGroupOption;
use DB;

class FirmContractComboProduct extends Model
{
    public function parent () {
        return $this->belongsTo('App\Model\Sale\Firm\Contract\FirmContractCombo', 'parent_id','id');
    }
}
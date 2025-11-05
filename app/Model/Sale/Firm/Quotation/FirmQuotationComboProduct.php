<?php

namespace App\Model\Sale\Firm\Quotation;

use Illuminate\Database\Eloquent\Model;
use App\Model\Sale\PromoCampaignProductCheckpointGroupOption;
use DB;

class FirmQuotationComboProduct extends Model
{
    public function parent () {
        return $this->belongsTo('App\Model\Sale\Firm\Quotation\FirmQuotationCombo', 'parent_id','id');
    }
}
<?php

namespace App\Model\Sale\Firm\Contract;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Product;

class FirmContractComboCategory extends Model
{
    public function parent () {
        return $this->belongsTo('App\Model\Sale\Firm\Contract\FirmContract', 'parent_id','id');
    }

    public function combo_campaigns () {
        return $this->hasMany('App\Model\Sale\Firm\Contract\FirmContractCombo', 'firm_contract_combo_category_id','id');
    }
}
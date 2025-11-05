<?php

namespace App\Model\Sale\Firm\Quotation;

use Illuminate\Database\Eloquent\Model;
use DB;
use App\Product;

class FirmQuotationComboCategory extends Model
{
    public function parent () {
        return $this->belongsTo('App\Model\Sale\Firm\Quotation\FirmQuotation', 'parent_id','id');
    }

    public function combo_campaigns () {
        return $this->hasMany('App\Model\Sale\Firm\Quotation\FirmQuotationCombo', 'firm_quotation_combo_category_id','id');
    }
}
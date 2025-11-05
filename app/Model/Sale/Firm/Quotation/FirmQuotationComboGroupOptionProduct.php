<?php

namespace App\Model\Sale\Firm\Quotation;

use Illuminate\Database\Eloquent\Model;
use DB;

class FirmQuotationComboGroupOptionProduct extends Model
{
    public function product () {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }
}
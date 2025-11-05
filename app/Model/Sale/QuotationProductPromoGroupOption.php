<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;
use DB;

class QuotationProductPromoGroupOption extends Model
{
    public function product () {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }
}

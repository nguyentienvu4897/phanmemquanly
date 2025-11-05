<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use DB;

class ProductExportRequestComboGroupOptionProduct extends Model
{
    public function product () {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }
}

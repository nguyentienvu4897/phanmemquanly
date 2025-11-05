<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class StockOfCompany extends Model
{

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function stock () {
        return $this->belongsTo(Stock::class, 'stock_id', 'id');
    }

    public function company () {
        return $this->belongsTo('App\Model\Common\Company', 'company_id', 'id');
    }
}

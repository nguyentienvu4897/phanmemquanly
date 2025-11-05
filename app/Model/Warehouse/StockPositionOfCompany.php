<?php

namespace App\Model\Warehouse;
use App\Product;
use App\Model\Warehouse\Stock;

use Illuminate\Database\Eloquent\Model;

class StockPositionOfCompany extends Model
{
    public function stock() {
        return $this->belongsTo(Stock::class, 'stock_id', 'id');
    }

    public function position () {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id','id');
    }

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }


}

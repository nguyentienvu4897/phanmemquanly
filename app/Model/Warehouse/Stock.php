<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $cast = ['total_qty' => 'integer', 'prepick_qty' => 'integer'];

    public function warehouse () {
        return $this->belongsTo('App\Model\Warehouse\Warehouse', 'warehouse_id','id');
    }

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function details() {
        return $this->hasMany('App\Model\Warehouse\StockPosition', 'stock_id','id');
    }

    public function accoutingStock()
    {
        return $this->hasMany('App\Model\Warehouse\AccoutingStock','stock_id','id');
    }
}

<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class PrepickStock extends Model
{
    protected $cast = ['qty' => 'integer'];

    public CONST GIU = 1;

    public function details() {
        return $this->hasMany('App\Model\Warehouse\PrepickStockDetail', 'prepick_stock_id','id');
    }
}

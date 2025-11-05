<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class PriceCalculateRequestProductCost extends Model
{
    public function cost() {
        return $this->belongsTo( 'App\Model\Accounting\Cost', 'cost_id', 'id' );
    }

}

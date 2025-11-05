<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class PriceCalculateProductCost extends Model
{
	public function parent() {
        return $this->belongsTo('App\Model\Order\PriceCalculateProduct', 'parent_id', 'id');
    }

    public function cost() {
        return $this->belongsTo( 'App\Model\Accounting\Cost', 'cost_id', 'id' );
    }

	public function getCostValueAttribute() {
		return floor($this->parent->exchanged_price * ($this->value ?: 0) / 100);
	}
}

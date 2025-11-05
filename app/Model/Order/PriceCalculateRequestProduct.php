<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class PriceCalculateRequestProduct extends Model
{

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

	public function costs() {
        return $this->hasMany('App\Model\Order\PriceCalculateRequestProductCost', 'parent_id', 'id');
    }

	public function syncCosts($costs) {
		if ($costs) {
			foreach ($costs as $c) {
				$item = new PriceCalculateRequestProductCost();
				$item->parent_id = $this->id;
				$item->price_calculate_request_id = $this->parent_id;
				$item->cost_id = $c['cost_id'];
				$item->cost_name = $item->cost->name;
				$item->value = setDefault($c, 'value');
				$item->save();
			}
		}
	}

	public function getRowspanAttribute() {
		return count($this->costs);
	}

}

<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class PriceCalculateResultProduct extends Model
{

	public function parent() {
        return $this->belongsTo('App\Model\Order\PriceCalculateResult', 'parent_id', 'id');
    }

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

	public function prices() {
        return $this->hasMany('App\Model\Order\PriceCalculateResultProductPrice', 'parent_id', 'id');
    }

	public function syncPrices($prices) {
		if ($prices) {
			foreach ($prices as $p) {
				$item = new PriceCalculateResultProductPrice();
				$item->parent_id = $this->id;
				$item->price_type_id = $p->price_type_id;
				$item->price = $p->price;
				$item->coefficient = $p->coefficient;
				$item->sale_max_percent = $p->sale_max_percent;
				$item->save();

				$item->syncExpectedPrices($p->expected_prices);
			}
		}
	}
}

<?php

namespace App\Model\Order;

use Illuminate\Database\Eloquent\Model;
use Auth;

class PriceCalculateResultProductPrice extends Model {

    public function expected_prices() {
        return $this->hasMany('App\Model\Order\PriceCalculateResultProductExpectedPrice', 'parent_id', 'id');
    }

    public function price_type() {
        return $this->belongsTo('App\Model\Product\PriceType', 'price_type_id', 'id' );
    }

	public function syncExpectedPrices($list) {
		if ($list) {
			foreach ($list as $l) {
				$item = new PriceCalculateResultProductExpectedPrice();
				$item->parent_id = $this->id;
				$item->price = $l->price;
				$item->coefficient = $l->coefficient;
				$item->sale_max_percent = $l->sale_max_percent;
				$item->effect_date = $l->effect_date;
				$item->save();
			}
		}
	}

}

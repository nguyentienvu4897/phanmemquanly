<?php

namespace App\Model\Order;

use Illuminate\Database\Eloquent\Model;
use Auth;

class PriceCalculateProductPrice extends Model {

    public function expected_prices() {
        return $this->hasMany('App\Model\Order\PriceCalculateProductExpectedPrice', 'parent_id', 'id');
    }

    public function price_type() {
        return $this->belongsTo('App\Model\Product\PriceType', 'price_type_id', 'id' );
    }

	public function syncExpectedPrices($list) {
		if ($list) {
			foreach ($list as $l) {
				$item = new PriceCalculateProductExpectedPrice();
				$item->parent_id = $this->id;
				$item->price_calculate_id = $this->price_calculate_id;
				$item->price = setDefault($l, 'price');
				$item->coefficient = setDefault($l, 'coefficient');
				$item->sale_max_percent = setDefault($l, 'sale_max_percent', 0);
				$item->effect_date = setDefault($l, 'effect_date');
				$item->save();
			}
		}
	}

}

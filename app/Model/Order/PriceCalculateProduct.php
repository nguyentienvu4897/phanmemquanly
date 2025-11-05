<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class PriceCalculateProduct extends Model
{

	public function parent() {
        return $this->belongsTo('App\Model\Order\PriceCalculate', 'parent_id', 'id');
    }

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

	public function costs() {
        return $this->hasMany('App\Model\Order\PriceCalculateProductCost', 'parent_id', 'id');
    }

	public function prices() {
        return $this->hasMany('App\Model\Order\PriceCalculateProductPrice', 'parent_id', 'id');
    }

	public function syncCosts($costs) {
		if ($costs) {
			foreach ($costs as $c) {
				$item = new PriceCalculateProductCost();
				$item->parent_id = $this->id;
				$item->price_calculate_id = $this->parent_id;
				$item->cost_id = $c['cost_id'];
				$item->cost_name = $item->cost->name;
				$item->value = setDefault($c, 'value');
				$item->save();
			}
		}
	}

	public function syncPrices($prices) {
		if ($prices) {
			foreach ($prices as $p) {
				$item = new PriceCalculateProductPrice();
				$item->parent_id = $this->id;
				$item->price_calculate_id = $this->parent_id;
				$calculate_request_product = PriceCalculateRequestProduct::where('parent_id', $this->parent->price_calculate_request_id)
					->where('product_id', $this->product_id)
					->where('unit_id', $this->unit_id)
					->first();

				$asking_request_product = PriceAskingRequestProduct::query()
					->where('parent_id', $this->parent->price_calculate_request->price_asking_request_id)
					->where('product_id', $this->product_id)
					->where('unit_id', $this->unit_id)
					->first();

				$item->price_asking_request_product_id = $asking_request_product->id;
				$item->price_calculate_request_product_id = $calculate_request_product->id;

				$item->price_type_id = $p['price_type_id'];
				$item->price = setDefault($p, 'price');
				$item->coefficient = setDefault($p, 'coefficient');
				$item->sale_max_percent = setDefault($p, 'sale_max_percent', 0);

				$item->save();

				$item->syncExpectedPrices(setDefault($p, 'expected_prices'));
			}
		}
	}

	public function getExchangedPriceAttribute() {
		return floor($this->supplier_price * $this->parent->exchange_rate);
	}

	public function getSumCostAttribute() {
		$sum = 0;
		foreach ($this->costs as $c) {
			$sum += $c->cost_value;
		}
		return $sum;
	}

	public function getCostPriceAttribute() {
		return $this->exchanged_price + $this->sum_cost + $this->other_cost;
	}

	public function getRowspanAttribute() {
		return count($this->costs);
	}

}

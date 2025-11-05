<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class PriceAskingRequestProduct extends Model
{
    protected $table = 'price_asking_request_products';

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

	public function getDataForEdit() {
        $product = $this->product;
        $result = $product->data;
        foreach ($this->toArray() as $key => $value) {
            if (!isset($result[$key])) $result[$key] = $value;
        }
        return $result;
    }

}

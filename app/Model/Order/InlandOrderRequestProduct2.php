<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandOrderRequestProduct2 extends Model
{
    protected $table = 'inland_order_request_product2';

    public function customers() {
        return $this->hasMany('App\Model\Order\InlandOrderRequestProductDetail2', 'parent_id', 'id');
    }

    public function manufacture() {
        return $this->belongsTo( 'App\Model\Product\Manufacture', 'manufacture_id', 'id' );
    }

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function model() {
        return $this->belongsTo( 'App\Model\Product\ProductModel', 'model_id', 'id' );
    }

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }

    public function order_request() {
        return $this->belongsTo('App\Model\Order\InlandOrderRequest2', 'parent_id', 'id');
    }

    public function getRowSpanAttribute() {
        return count($this->customers);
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

<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class RootOrderRequestProduct extends Model
{
    const DANG_TAO = 1;
    const CHO_TONG_HOP_DON_HANG = 2;
    const CHO_DUYET_TONG_HOP_DON_HANG = 3;
    const CHO_DDH_DUYET = 4;
    const CHO_LAP_HOP_DONG = 5;
    const DANG_LAP_HOP_DONG = 6;
    const DA_DUYET_HOP_DONG = 7;

    public function notification_orderable() {
        return $this->morphTo();
    }

    public function customers() {
        return $this->hasMany(RootOrderRequestProductDetail::class, 'parent_id', 'id');
    }

    public function root_customers() {
        return  $this->hasMany(RootOrderRequestProductDetail::class, 'parent_id', 'id')->where('root_request_qty', '>', 0);
    }

    public function details() {
        return $this->hasMany(RootOrderRequestProductDetail::class, 'parent_id', 'id');
    }

    public function root_details() {
        return  $this->hasMany(RootOrderRequestProductDetail::class, 'parent_id', 'id')->where('root_request_qty', '>', 0);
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

    public function root_order_request() {
        return $this->belongsTo(RootOrderRequest::class, 'parent_id', 'id');
    }

    public function root_order_request_switch() {
        return $this->belongsTo(RootOrderRequest::class, 'root_order_request_switch_id', 'id');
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

<?php

namespace App\Model\Warehouse;
use Illuminate\Database\Eloquent\Model;

class ProductTransferRequestProduct extends Model
{
    public function customers() {
        return $this->hasMany('App\Model\Warehouse\ProductTransferRequestProductDetail', 'parent_id', 'id');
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

    public function parent() {
        return $this->belongsTo('App\Model\Warehouse\ProductTransferRequest', 'parent_id', 'id');
    }

    public function product_transfer_request() {
        return $this->belongsTo('App\Model\Warehouse\ProductTransferRequest', 'parent_id', 'id');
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

<?php

namespace App\Model\Warehouse;
use Illuminate\Database\Eloquent\Model;

class ProductTransferRequestProductDetail extends Model
{
	public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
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

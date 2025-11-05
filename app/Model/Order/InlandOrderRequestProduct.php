<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InlandOrderRequestProduct extends Model
{
    public function customers() {
        return $this->hasMany('App\Model\Order\InlandOrderRequestProductDetail', 'parent_id', 'id')
        ->select("inland_order_request_product_details.*", "customers.code as customer_code")
        ->leftjoin("customers", "inland_order_request_product_details.customer_id", "=", "customers.id");
    }

    public function buyers() {
        return $this->hasMany('App\Model\Order\InlandOrderRequestProductBuyer', 'request_product_id', 'id');
    }

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }

    public function product_detail() {
        return $this->hasMany(InlandOrderRequestProductDetail::class, 'parent_id', 'id');
    }

    public function supplier() {
        return $this->belongsTo( 'App\Model\Sale\Supplier', 'supplier_id', 'id' );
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

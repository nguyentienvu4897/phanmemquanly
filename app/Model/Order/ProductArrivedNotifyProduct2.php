<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class ProductArrivedNotifyProduct2 extends Model
{
    protected $table = "product_arrived_notify_product2";

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function model() {
        return $this->belongsTo( 'App\Model\Product\ProductModel', 'model_id', 'id' );
    }

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }

    public function details() {
        return $this->hasMany('App\Model\Order\ProductArrivedNotifyProductDetail2', 'parent_id', 'id');
    }

    public function invoice_product2() {
        return $this->belongsTo(InvoiceProduct2::class, 'invoice_product2_id', 'id');
    }

    public function parent() {
        return $this->belongsTo(ProductArrivedNotify2::class, 'parent_id', 'id');
    }
}

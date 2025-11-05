<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class OrderSummaryPromotion2 extends Model
{
    protected $table = 'order_summary_promotion2';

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
        return $this->belongsTo('App\Model\Order\OrderSummary2', 'parent_id', 'id');
    }
}

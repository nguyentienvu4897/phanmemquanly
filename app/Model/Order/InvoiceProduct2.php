<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class InvoiceProduct2 extends Model
{
    protected $table = "invoice_product2";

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
        return $this->hasMany(InvoiceProductDetail2::class, 'parent_id', 'id');
    }

    public function units() {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }

    public function buy_contract_product2() {
        return $this->belongsTo(BuyContractProduct2::class, 'buy_contract_product2_id', 'id');
    }
}

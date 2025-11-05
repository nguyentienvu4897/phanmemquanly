<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class FinalRuleInlandBuyContractProduct extends Model
{
    protected $table = "final_rule_inland_buy_contract_products";

    public function unit() {
        return $this->belongsTo( 'App\Model\Product\Unit', 'unit_id', 'id' );
    }

    public function model() {
        return $this->belongsTo( 'App\Model\Product\ProductModel', 'model_id', 'id' );
    }

    public function product() {
        return $this->belongsTo( 'App\Product', 'product_id', 'id' );
    }

    public function units() {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }
}

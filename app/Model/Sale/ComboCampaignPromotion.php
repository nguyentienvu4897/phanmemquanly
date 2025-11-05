<?php

namespace App\Model\Sale;
use Illuminate\Database\Eloquent\Model;
use App\Model\Product\Unit;
use App\Product;

class ComboCampaignPromotion extends Model
{

    public function units() {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }

    public function product() {
        return $this->belongsTo('App\Product', 'product_id','id');
    }
}

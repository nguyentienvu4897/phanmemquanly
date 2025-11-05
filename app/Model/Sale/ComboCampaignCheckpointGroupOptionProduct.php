<?php

namespace App\Model\Sale;
use Illuminate\Database\Eloquent\Model;

class ComboCampaignCheckpointGroupOptionProduct extends Model
{
    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function units() {
        return $this->hasMany('App\Model\Product\ProductUnit', 'product_id', 'product_id');
    }
}

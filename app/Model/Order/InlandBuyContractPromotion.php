<?php

namespace App\Model\Order;

use App\Model\Product\Unit;
use App\Product;
use Illuminate\Database\Eloquent\Model;

class InlandBuyContractPromotion extends Model
{
    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}

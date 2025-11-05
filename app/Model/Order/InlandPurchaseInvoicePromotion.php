<?php

namespace App\Model\Order;

use App\Product;
use Illuminate\Database\Eloquent\Model;

class InlandPurchaseInvoicePromotion extends Model
{
    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

}

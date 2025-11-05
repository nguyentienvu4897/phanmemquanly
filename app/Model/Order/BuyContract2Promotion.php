<?php

namespace App\Model\Order;

use App\Product;
use Illuminate\Database\Eloquent\Model;

class BuyContract2Promotion extends Model
{
    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function purchase_invoice () {
        return $this->belongsTo(PurchaseInvoice::class, 'pi_id', 'id');
    }

    public function pi_promotion () {
        return $this->belongsTo(PurchaseInvoicePromotion::class, 'pi_promotion_id', 'id');
    }

}

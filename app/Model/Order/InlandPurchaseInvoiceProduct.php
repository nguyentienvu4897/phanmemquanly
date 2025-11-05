<?php

namespace App\Model\Order;

use App\Product;
use Illuminate\Database\Eloquent\Model;

class InlandPurchaseInvoiceProduct extends Model
{

    public function deliveries() {
        return $this->hasMany(InlandPurchaseInvoiceProductDelivery::class, 'inland_purchase_invoice_product_id', 'id');
    }

    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}

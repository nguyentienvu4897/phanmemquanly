<?php

namespace App\Model\Order;

use App\Product;
use Illuminate\Database\Eloquent\Model;

class PurchaseInvoiceProduct extends Model
{
    protected $table = 'purchase_invoice_products';

    public function deliveries() {
        return $this->hasMany(PurchaseInvoiceProductDelivery::class, 'purchase_invoice_product_id', 'id');
    }

    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }
}

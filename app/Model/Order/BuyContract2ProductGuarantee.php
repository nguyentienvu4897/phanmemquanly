<?php

namespace App\Model\Order;

use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirmProductItem;
use App\Product;
use Illuminate\Database\Eloquent\Model;

class BuyContract2ProductGuarantee extends Model
{
    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function firm_warranty_confirm_item () {
        return $this->belongsTo(FirmWarrantyConfirmProductItem::class, 'firm_warranty_confirm_item_id', 'id');
    }
}

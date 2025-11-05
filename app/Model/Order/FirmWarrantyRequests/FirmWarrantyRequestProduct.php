<?php

namespace App\Model\Order\FirmWarrantyRequests;
use App\BaseModel;
use App\Product;

class FirmWarrantyRequestProduct extends BaseModel
{

    protected $fillable = [
        'firm_warranty_request_id',
        'product_id',
        'product_code',
        'product_name',
        'model_id',
        'model_name',
        'all_barcodes',
        'unit_id',
        'note',
        'serial',
        'content',
        'customer_id',
        'customer_name',
        'customer_code',
        'contractable_id',
        'contractable_type',
        'contractable_code',
        'attachment',
        'in_stock'
    ];

    public function items () {
        return $this->hasMany(FirmWarrantyRequestProductItem::class, 'firm_warranty_request_product_id', 'id');
    }

    public function costs () {
        return $this->hasMany(FirmWarrantyRequestProductCost::class, 'firm_warranty_request_product_id', 'id');
    }

    public function product () {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }




}

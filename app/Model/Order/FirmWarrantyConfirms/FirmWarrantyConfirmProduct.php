<?php

namespace App\Model\Order\FirmWarrantyConfirms;
use App\BaseModel;
use App\Model\Sale\Customer;
use App\Product;

class FirmWarrantyConfirmProduct extends BaseModel
{

    protected $fillable = [
        'firm_warranty_confirm_id',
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
        'in_stock',
        'currency_id',
        'exchange_rate'
    ];

    public function items () {
        return $this->hasMany(FirmWarrantyConfirmProductItem::class, 'firm_warranty_confirm_product_id', 'id');
    }

    public function costs () {
        return $this->hasMany(FirmWarrantyConfirmProductCost::class, 'firm_warranty_confirm_product_id', 'id');
    }

    public function product () {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function customer () {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function firm_warranty_confirm () {
        return $this->belongsTo(FirmWarrantyConfirm::class, 'firm_warranty_confirm_id', 'id');
    }




}

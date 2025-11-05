<?php

namespace App\Model\Order\FirmWarrantys;
use App\BaseModel;


class FirmWarrantyProductItem extends BaseModel
{
    protected $fillable = [
        'firm_warranty_id',
        'firm_warranty_product_id',
        'product_id',
        'product_name',
        'product_code',
        'qty'
    ];
}

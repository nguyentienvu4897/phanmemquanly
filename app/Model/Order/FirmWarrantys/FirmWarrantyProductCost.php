<?php

namespace App\Model\Order\FirmWarrantys;
use App\BaseModel;


class FirmWarrantyProductCost extends BaseModel
{
    protected $fillable = [
        'firm_warranty_id',
        'firm_warranty_product_id',
        'cost_name',
        'english_name',
        'amount',
        'amount_foreign'
    ];
}

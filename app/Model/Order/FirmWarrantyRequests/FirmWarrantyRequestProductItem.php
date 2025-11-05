<?php

namespace App\Model\Order\FirmWarrantyRequests;
use App\BaseModel;


class FirmWarrantyRequestProductItem extends BaseModel
{
    protected $fillable = [
        'firm_warranty_request_id',
        'firm_warranty_request_product_id',
        'product_id',
        'product_name',
        'product_code',
        'qty'
    ];
}

<?php

namespace App\Model\Order\FirmWarrantyRequests;
use App\BaseModel;


class FirmWarrantyRequestProductCost extends BaseModel
{
    protected $fillable = [
        'firm_warranty_request_id',
        'firm_warranty_request_product_id',
        'cost_name',
        'amount'
    ];
}

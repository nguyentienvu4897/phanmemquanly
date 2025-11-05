<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Employee;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Product;
use GuzzleHttp\Psr7\UploadedFile;

class WrAccountingServiceRequestCost extends BaseModel
{
    protected $fillable = [
        'wr_accounting_service_request_id',
        'cost_id', 'cost_name',
        'price',
        'price_extra',
        'price_after_extra',
        'discount_price',
        'discount_value',
        'price_after_discount',
        'cost_price'
    ];

}

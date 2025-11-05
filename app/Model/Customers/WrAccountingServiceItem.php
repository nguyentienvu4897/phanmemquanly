<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Employee;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Product;
use GuzzleHttp\Psr7\UploadedFile;

class WrAccountingServiceItem extends BaseModel
{
    protected $fillable = [
        'wr_accounting_service_id',
        'service_id',
        'service_name',
        'qty',
        'price',
        'amount',
        'price_extra',
        'price_after_extra',
        'amount_after_extra',
        'rebate_price',
        'price_after_discount',
        'amount_after_discount',
        'discount_price',
        'amount_cost_price'
    ];
}

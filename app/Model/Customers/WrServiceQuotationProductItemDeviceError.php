<?php

namespace App\Model\Customers;

use App\BaseModel;

class WrServiceQuotationProductItemDeviceError extends BaseModel
{

    protected $fillable = [
        'wr_service_quotation_product_id',
        'wr_service_quotation_id',
        'wr_service_quotation_product_item_id',
        'device_error_id',
        'product_name',
        'product_id',
        'unit_name',
        'unit_id',
        'price',
        'sell_price',
    ];
}

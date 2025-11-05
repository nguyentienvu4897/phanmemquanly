<?php

namespace App\Model\Customers;

use App\BaseModel;

class WrServiceQuotationProductServiceDeviceError extends BaseModel
{

    protected $fillable = [
        'wr_service_quotation_product_id',
        'wr_service_quotation_id',
        'wr_service_quotation_product_service_id',
        'device_error_id',
        'cost_name',
        'cost_id',
        'price',
        'sell_price',
        'type'
    ];
}

<?php

namespace App\Model\Customers;

use App\BaseModel;

class WrServiceContractProductItemDeviceError extends BaseModel
{

    protected $fillable = [
        'wr_service_contract_product_id',
        'wr_service_contract_id',
        'wr_service_contract_product_item_id',
        'device_error_id',
        'product_name',
        'product_id',
        'unit_name',
        'unit_id',
        'price',
        'sell_price',
    ];
}

<?php

namespace App\Model\Customers;

use App\BaseModel;

class WrServiceContractProductServiceDeviceError extends BaseModel
{

    protected $fillable = [
        'wr_service_contract_product_id',
        'wr_service_contract_id',
        'wr_service_contract_product_service_id',
        'device_error_id',
        'cost_name',
        'cost_id',
        'price',
        'sell_price',
        'type'
    ];
}

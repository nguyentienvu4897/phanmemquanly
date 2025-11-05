<?php

namespace App\Model\Customers;

use App\BaseModel;

class WrServiceContractPayment extends BaseModel
{
    protected $fillable = [
        'wr_service_contract_id',
        'amount',
        'percent',
        'index',
        'addition_content',
    ];
}

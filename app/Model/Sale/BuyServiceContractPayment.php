<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Sale\BuyServiceContract;

class BuyServiceContractPayment extends BaseModel
{
    protected $fillable = [
        'buy_service_contract_id',
        'index',
        'percent',
        'amount',
        'payment_method',
        'note',
        'payment_time'
    ];

    public function buyServiceContract()
    {
        return $this->belongsTo(BuyServiceContract::class);
    }
}

<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Accounting\Cost;
use App\Product;
use App\Model\Sale\BuyServiceContract;

class BuyServiceContractRequest extends BaseModel
{
    protected $fillable = [
        'buy_service_contract_id',
        'buy_service_request_id',
    ];

    public function buy_service_request ()
    {
        return $this->belongsTo(BuyServiceRequest::class, 'buy_service_request_id');
    }


}

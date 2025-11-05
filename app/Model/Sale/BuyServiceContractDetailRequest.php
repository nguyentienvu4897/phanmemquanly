<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Accounting\Cost;
use App\Product;
use App\Model\Sale\BuyServiceContract;

class BuyServiceContractDetailRequest extends BaseModel
{
    protected $fillable = [
        'parent_id',
        'buy_service_contract_id',
        'qty',
        'buy_service_request_id',
        'buy_service_request_detail_id',
        'accounted_qty'
    ];

    public function buy_service_request()
    {
        return $this->belongsTo(BuyServiceRequest::class, 'buy_service_request_id', 'id');
    }

}

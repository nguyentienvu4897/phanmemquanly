<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Accounting\Cost;
use App\Product;
use App\Model\Sale\BuyServiceContract;

class BuyServiceAccountingDetailRequest extends BaseModel
{
    protected $fillable = [
        'parent_id',
        'buy_service_accounting_id',
        'qty',
        'buy_service_request_id',
        'buy_service_request_detail_id',
        'buy_service_accounting_request_detail_request_id'
    ];

    public function buy_service_request()
    {
        return $this->belongsTo(BuyServiceRequest::class, 'buy_service_request_id', 'id');
    }

    public function buy_service_accounting_request_detail_request()
    {
        return $this->belongsTo(BuyServiceAccountingRequestDetailRequest::class, 'buy_service_accounting_request_detail_request_id', 'id');
    }

}

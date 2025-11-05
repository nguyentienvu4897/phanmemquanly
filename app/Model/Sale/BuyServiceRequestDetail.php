<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Product;

class BuyServiceRequestDetail extends BaseModel
{
    protected $fillable = [
        'parent_id',
        'cost_id',
        'cost_name',
        'qty',
        'price',
        'amount',
        'price_approve',
        'amount_approve',
        'supplier_id',
        'supplier_code',
        'supplier_name'
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function buy_service_request()
    {
        return $this->belongsTo(BuyServiceRequest::class, 'parent_id', 'id');
    }
}

<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Product;

class BuyServiceAccountingRequestDetail extends BaseModel
{
    protected $fillable = [
        'parent_id',
        'cost_id',
        'cost_name',
        'qty',
        'price',
        'amount',
    ];

    public function requests () {
        return $this->hasMany(BuyServiceAccountingRequestDetailRequest::class, 'parent_id', 'id');
    }
}

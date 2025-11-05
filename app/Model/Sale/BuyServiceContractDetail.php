<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Accounting\Cost;
use App\Product;
use App\Model\Sale\BuyServiceContract;

class BuyServiceContractDetail extends BaseModel
{
    protected $fillable = [
        'buy_service_contract_id',
        'cost_id',
        'cost_name',
        'qty',
        'price',
        'amount',
    ];

    public function cost()
    {
        return $this->belongsTo(Cost::class);
    }

    public function buyServiceContract()
    {
        return $this->belongsTo(BuyServiceContract::class);
    }



    public function requests ()
    {
        return $this->hasMany(BuyServiceContractDetailRequest::class, 'parent_id', 'id');
    }
}

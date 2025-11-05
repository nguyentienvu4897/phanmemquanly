<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Accounting\CostDebt;
use App\Model\Accounting\Work;
use App\Product;

class BuyServiceAccountingDetail extends BaseModel
{
    protected $fillable = [
        'parent_id',
        'cost_id',
        'cost_name',
        'qty',
        'price',
        'amount',
        'work_id',
        'cost_debt_id'
    ];

    public function requests ()
    {
        return $this->hasMany(BuyServiceAccountingDetailRequest::class, 'parent_id', 'id');
    }

    public function cost_debt ()
    {
        return $this->belongsTo(CostDebt::class, 'cost_debt_id');
    }

    public function work ()
    {
        return $this->belongsTo(Work::class, 'work_id');
    }
}

<?php

namespace App\Model\Sale;

use App\Model\Accounting\Cost;
use Illuminate\Database\Eloquent\Model;

class ContractCost extends Model
{
    public function cost () {
        return $this->belongsTo(Cost::class);
    }

	public function getNetPriceAttribute() {
        return $this->price * (100 - $this->company_discount_percent) / 100;
    }

    public function getSaleMaxPercentAttribute() {
        return $this->company_discount_percent;
    }
}

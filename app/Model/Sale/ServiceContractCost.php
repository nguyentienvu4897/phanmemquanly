<?php

namespace App\Model\Sale;

use App\Model\Accounting\CompanyCost;
use App\Model\Accounting\Cost;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ServiceContractCost extends Model
{
    public function cost()
    {
        return $this->belongsTo(Cost::class);
    }

    public function getSaleMaxPercentAttribute($value) {
        if (!$value) {
            $company_cost = CompanyCost::where('cost_id', $this->cost_id)->where('company_id', Auth::user()->info->company_id)->first();
            return $company_cost ? $company_cost->discount : 0;
        } else {
            return $value;
        }
    }
}

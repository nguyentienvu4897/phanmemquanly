<?php

namespace App\Model\Plan\Market;

use Illuminate\Database\Eloquent\Model;

class MarketEmployeePlanMonth extends Model
{
    protected $guarded = [];

    public function provinces() {
        return $this->hasMany('App\Model\Plan\Market\MarketEmployeePlanProvince', 'market_employee_plan_month_id', 'id');
    }
}

<?php

namespace App\Model\Plan\Market;

use Illuminate\Database\Eloquent\Model;

class MarketEmployeePlanProvince extends Model
{
    protected $guarded = [];

    public function customers() {
        return $this->hasMany('App\Model\Plan\Market\MarketEmployeePlanCustomer', 'market_employee_plan_province_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function province()
    {
        return $this->belongsTo('App\Model\Common\Province', 'province_id', 'id');
    }
}

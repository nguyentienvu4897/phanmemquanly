<?php

namespace App\Model\Plan;

use Illuminate\Database\Eloquent\Model;

class SalesEmployeePlanProvince extends Model
{
    protected $guarded = [];

    public function customers() {
        return $this->hasMany('App\Model\Plan\SalesEmployeePlanCustomer', 'sale_employee_plan_province_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function province()
    {
        return $this->belongsTo('App\Model\Common\Province', 'province_id', 'id');
    }
}

<?php

namespace App\Model\Plan;

use Illuminate\Database\Eloquent\Model;

class SalesEmployeePlanMonth extends Model
{
    protected $guarded = [];

    public function provinces() {
        return $this->hasMany('App\Model\Plan\SalesEmployeePlanProvince', 'sale_employee_plan_month_id', 'id');
    }
}

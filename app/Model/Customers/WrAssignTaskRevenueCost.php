<?php

namespace App\Model\Customers;

use App\BaseModel;


class WrAssignTaskRevenueCost extends BaseModel
{

    protected $fillable = [
        'wr_assign_task_id',
        'cost_id',
        'cost_name',
        'rate_effort',
        'is_completed',
        'benefit_rate',
        'rate_effort_approve',
        'rate_effort_result'
    ];
}

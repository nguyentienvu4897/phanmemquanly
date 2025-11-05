<?php

namespace App\Model\Customers;

use App\BaseModel;


class WrAssignTaskP3Work extends BaseModel
{

    protected $fillable = [
        'wr_assign_task_id',
        'work_name',
        'rate_effort',
        'rate_effort_approve',
        'note',
        'is_completed'

    ];
}

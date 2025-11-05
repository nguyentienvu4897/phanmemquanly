<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Employee;


class WrAssignTaskTimesheet extends BaseModel
{

    protected $fillable = [
        'wr_assign_task_id',
        'day',
        'checkin',
        'checkout',
        'checkin_actual',
        'checkout_actual',
        'time',
        'time_actual'
    ];
}

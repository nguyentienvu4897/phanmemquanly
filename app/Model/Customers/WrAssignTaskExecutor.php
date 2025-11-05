<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Employee;


class WrAssignTaskExecutor extends BaseModel
{

    protected $fillable = [
        'wr_assign_task_id',
        'employee_id',
        'employee_name',
        'rate_effort',
        'bill_deliverying',
        'bill_do_first',
        'real_work',
        'real_work_exchange',
        'rate_benefit',
        'real_work_income',
        'work_money_p3'
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function obj_bill_do_first ()
    {
        return $this->belongsTo(WrAssignTask::class, 'bill_do_first', 'id');
    }
}

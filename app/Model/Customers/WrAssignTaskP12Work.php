<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Employee;


class WrAssignTaskP12Work extends BaseModel
{

    protected $fillable = [
        'wr_assign_task_id',
        'employee_id',
        'employee_name',
        'road_id',
        'transport_type_id',
        'rate_effort',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}

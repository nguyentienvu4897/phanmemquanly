<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Employee;
use App\Model\Common\Company;
use App\Product;
use App\Model\Common\Config;
use App\Model\Common\Department;
use App\Model\Warehouse\ProductExportRequest;
use Auth;



class HandOverWorkDetailEmployee extends BaseModel
{

    protected $fillable = [
        'hand_over_work_id',
        'hand_over_work_detail_id',
        'receiver_id',
        'department_receiver_id',
        'department_percent',
        'employee_percent'
    ];

    public function receiver ()
    {
        return $this->belongsTo(Employee::class, 'receiver_id', 'id');
    }

    public function department_receiver ()
    {
        return $this->belongsTo(Department::class, 'department_receiver_id', 'id');
    }

}

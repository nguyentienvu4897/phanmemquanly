<?php

namespace App\Model\Order\AssignDepartmentBallot;
use App\Employee;
use App\Model\Common\Department;
use App\Model\Product\Manufacture;
use Illuminate\Database\Eloquent\Model;

class AssignHistory extends Model
{
    public function brandDepartment() {
        return $this->belongsTo(Department::class, 'brand_department_id');
    }

    public function buyDepartment() {
        return $this->belongsTo(Department::class, 'buy_department_id');
    }

    public function brandEmployee() {
        return $this->belongsTo(Employee::class, 'brand_employee_id');
    }

    public function buyEmployee() {
        return $this->belongsTo(Employee::class, 'buy_employee_id');
    }
}

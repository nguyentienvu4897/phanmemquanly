<?php

namespace App\Model\Assign;

use App\BaseModel;
use App\Employee;
use Illuminate\Database\Eloquent\Model;
use Auth;

class AssignEmployeeManufacture extends BaseModel {
    protected $guarded = [];

    public function assignEmployeeBallot() {
        return $this->belongsTo(AssignEmployeeBallot::class, 'assign_employee_ballot_id');
    }

    public function brandEmployee() {
        return $this->belongsTo(Employee::class, 'brand_employee_id');
    }

    public function buyEmployee() {
        return $this->belongsTo(Employee::class, 'buy_employee_id');
    }
}

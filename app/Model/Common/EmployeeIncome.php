<?php

namespace App\Model\Common;
use App\BaseModel;

class EmployeeIncome extends BaseModel
{
    protected $table = 'employee_incomes';

    protected $fillable = [
        'start_date',
        'end_date',
        'contract_type',
        'salary_coefficient',
        'regional_minimum',
        'base_salary',
        'advance_bonus',
        'fuel_allowance',
        'phone_allowance',
        'toxic_allowance',
        'house_allowance',
        'foreign_language_allowance',
        'other_allowance',
        'created_by'
    ];
}

<?php

namespace App\Model\IncomeExpenditure;

use App\BaseModel;
use App\Contract;
use App\Model\Accounting\Account;
use App\Model\Accounting\Bank;
use App\Model\Accounting\CostDebt;
use App\Model\Accounting\Work;
use App\Model\Common\Department;
use App\Model\Sale\Customer;

use Illuminate\Database\Eloquent\Model;

/**
 *
 */
class AdditionAccountingRequestDepartment extends Model
{
    protected $fillable = [
        'parent_id',
        'support_department_id',
        'support_department_name',
        'support_company_id',
        'work_name',
        'work_id',
        'monney',
        'status',
    ];

    /**
     * Get the parent request associated with this department request.
     */
    public function parentRequest()
    {
        return $this->belongsTo(AdditionAccountingRequest::class, 'parent_id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'support_department_id');
    }

    public function addition_employees()
    {
        return $this->hasMany(AdditionAccountingRequestEmployee::class, 'parent_id');
    }
}

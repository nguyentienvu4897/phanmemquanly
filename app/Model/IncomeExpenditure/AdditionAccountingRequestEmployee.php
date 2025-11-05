<?php

namespace App\Model\IncomeExpenditure;

use App\BaseModel;
use App\Contract;
use App\Model\Accounting\Account;
use App\Model\Accounting\Bank;
use App\Model\Accounting\CostDebt;
use App\Model\Accounting\Work;
use App\Model\Sale\Customer;

use Illuminate\Database\Eloquent\Model;

/**
 *
 */
class AdditionAccountingRequestEmployee extends Model
{
    protected $table = 'addition_accounting_request_employees';

    protected $fillable = [
        'addition_accounting_request_id',
        'parent_id',
        'employee_id',
        'employee_name',
        'employee_code',
        'commission_sale_percent',
        'work_name',
        'work_id',
        'monney',
        'status',
    ];

    // Nếu cần thiết, thiết lập các mối quan hệ với các model khác
    public function additionAccountingRequest()
    {
        return $this->belongsTo(AdditionAccountingRequest::class, 'addition_accounting_request_id');
    }

    public function parentDepartment()
    {
        return $this->belongsTo(AdditionAccountingRequestDepartment::class, 'parent_id');
    }
}

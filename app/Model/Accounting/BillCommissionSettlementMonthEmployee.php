<?php

namespace App\Model\Accounting;

use App\Employee;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class BillCommissionSettlementMonthEmployee extends Model
{
    protected $fillable = [
        'bill_commission_settlement_month_id',
        'employee_id',
        'employee_code',
        'employee_name',
        'sum_commission_month',
    ];


    public function bill_commission_settlement_month()
    {
        return $this->belongsTo(BillCommissionSettlementMonth::class, 'bill_commission_settlement_month_id', 'id');
    }


    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function contracts ()
    {
        return $this->hasMany(BillCommissionSettlementMonthEmployeeContract::class, 'bill_commission_settlement_month_employee_id', 'id');
    }
}

<?php

namespace App\Model\Accounting;

use App\BaseModel;
use App\Employee;
use Illuminate\Database\Eloquent\Model;

/**
 *
 *
 */
class BillCommissionSettlementQuarterEmployeeCreateContract extends Model
{
    protected $fillable = [
        'bill_commission_settlement_quarter_employee_id',
        'employee_id',
        'employee_code',
        'employee_name',
        'sum_diff_employee_amount',
        'sum_commission_cost',
        'sum_commission_month_contract',
        'sum_commission_month_employee',
        'sum_commission_quarter_contract',
        'sum_commission_quarter_employee',
        'sum_commission_employee',
        'sum_commission_contract',
        'sum_commission_bonus_contract',
        'sum_commission_bonus_employee',
        'sum_income_quarter',
        'progressive_approval_percent'
    ];


    public function bill_commission_settlement_quarter_employee()
    {
        return $this->belongsTo(BillCommissionSettlementQuarterEmployee::class, 'bill_commission_settlement_quarter_employee_id', 'id');
    }


    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function contracts()
    {
        return $this->hasMany(BillCommissionSettlementQuarterContract::class, 'bill_commission_settlement_quarter_employee_create_contract_id', 'id');
    }





}

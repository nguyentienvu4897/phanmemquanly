<?php

namespace App\Model\IncomeExpenditure;

use App\Contract;
use App\Model\Sale\Customer;
use Illuminate\Database\Eloquent\Model;

class BillAdjustDeptRequestDetailItem extends Model
{
    protected $fillable = [
        'bill_adjust_dept_request_detail_id',
        'customer_new_id',
        'customer_new_name',
        'contract_new_id',
        'contract_new_code',
        'contract_new_created_by',
        'money_new',
        'exportable_id',
        'exportable_code',
        'exportable_type',
        'contractable_id',
        'contractable_type',
        'is_begin'
    ];

    public function bill_adjust_dept_request_detail ()
    {
        return $this->belongsTo(BillAdjustDeptRequestDetail::class, 'bill_adjust_dept_request_detail_id', 'id');
    }

    public function customer_new()
    {
        return $this->belongsTo(Customer::class, 'customer_new_id', 'id');
    }

    public function contract_new()
    {
        return $this->belongsTo(Contract::class, 'contract_new_id', 'id');
    }

    public function exportable()
    {
        return $this->morphTo();
    }

    public function contractable()
    {
        return $this->morphTo();
    }

}

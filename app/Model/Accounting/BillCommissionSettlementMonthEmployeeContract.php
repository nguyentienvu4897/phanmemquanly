<?php

namespace App\Model\Accounting;

use App\Contract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class BillCommissionSettlementMonthEmployeeContract extends Model
{
    protected $fillable = [
        'bill_commission_settlement_month_id',
        'bill_commission_settlement_month_employee_id',
        'contractable_id',
        'contractable_type',
        'contractable_code',
        'commission_month',
        'customer_id',
        'customer_name',
        'customer_code',
        'exportable_id',
        'exportable_type',
        'exportable_code',
        'exportable_request_code',
        'exportable_request_id',
        'exportable_date_accounting',
        'contract_type'
    ];


    public function bill_commission_settlement_month_employee()
    {
        return $this->belongsTo(BillCommissionSettlementMonthEmployee::class, 'bill_commission_settlement_month_employee_id', 'id');
    }

    public function contractable()
    {
        return $this->morphTo();
    }

    public function exportable()
    {
        return $this->morphTo();
    }


}

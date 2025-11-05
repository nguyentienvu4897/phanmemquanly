<?php

namespace App\Model\IncomeExpenditure;

use App\BaseModel;
use App\Contract;
use App\Model\Accounting\Currency;
use App\Model\Sale\Customer;
use App\Model\Warehouse\ProductExportRequest;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $code
 * @property int $bill_adjust_dept_request_id
 * @property int $customer_old_id
 * @property int $contract_old_id
 * @property float $money_old
 * @property int $customer_new_id
 * @property int $contract_new_id
 * @property float $money_new
 *
 *
 */
class BillAdjustDeptRequestDetail extends Model
{
    protected $fillable = [
        'bill_adjust_dept_request_id',
        'bill_income_report_detail_id',
        'customer_old_id',
        'customer_old_name',
        'contract_old_id',
        'contract_old_code',
        'contract_old_created_by',
        'money_old',
        'contractable_id',
        'contractable_type',
        'exportable_id',
        'exportable_type',
        'exportable_code',
        'is_begin'

    ];

    public function customer_old()
    {
        return $this->belongsTo(Customer::class, 'customer_old_id', 'id');
    }

    public function customer_new()
    {
        return $this->belongsTo(Customer::class, 'customer_new_id', 'id');
    }

    public function contract_new()
    {
        return $this->belongsTo(Contract::class, 'contract_new_id', 'id');
    }

    public function contract_old()
    {
        return $this->belongsTo(Contract::class, 'contract_old_id', 'id');
    }

    public function exportable()
    {
        return $this->morphTo();
    }

    public function bill_income_report_detail()
    {
        return $this->belongsTo(BillIncomeReportDetail::class, 'bill_income_report_detail_id', 'id');
    }

    public function items ()
    {
        return $this->hasMany(BillAdjustDeptRequestDetailItem::class, 'bill_adjust_dept_request_detail_id', 'id');
    }

    public function contractable()
    {
        return $this->morphTo();
    }


}

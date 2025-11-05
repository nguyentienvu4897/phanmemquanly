<?php

namespace App\Model\IncomeExpenditure;

use App\BaseModel;
use App\Contract;
use App\Model\Accounting\Account;
use App\Model\Accounting\Bank;
use App\Model\Accounting\CostDebt;
use App\Model\Accounting\Currency;
use App\Model\Accounting\Work;
use App\Model\Sale\Customer;
use App\Model\Warehouse\ProductExportRequest;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $account_id
 * @property int $customer_id
 * @property string $customer_name
 * @property string $customer_code
 * @property float $money_value
 * @property string $note
 * @property int $contract_id
 * @property string $contract_code
 * @property string $contract_created_by
 * @property int $group_record
 * @property int $type
 *
 */
class BillAdjustDeptDetail extends Model
{
    protected $fillable = [
        'bill_adjust_dept_id',
        'bill_income_report_detail_id',
        'account_id',
        'account_name',
        'customer_id',
        'customer_code',
        'customer_name',
        'money_value_dept',
        'money_value_dept_exchange',
        'money_value_has',
        'money_value_has_exchange',
        'note',
        'contract_id',
        'contract_code',
        'contract_created_by',
        'group_record',
        'exportable_id',
        'exportable_code',
        'exportable_type',
        'contractable_id',
        'contractable_type',
        'bank_id',
        'bank_code',
        'bank_name',
        'bank_account_number',
        'cost_debt_id',
        'work_id',
        'is_begin',
        'objectable_id',
        'objectable_type',
        'objectable_code',
        'objectable_name',
        'firm_warranty_confirm_id',
        'firm_warranty_confirm_code',
        'inventory_discrepancy_handling_import_id',
        'inventory_discrepancy_handling_import_code'
    ];

    const TYPE_DEPT = 1;
    const TYPE_HAS = 2;


    public function bill_adjust_dept()
    {
        return $this->belongsTo(BillAdjustDept::class, 'bill_adjust_dept_id', 'id');
    }

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function contract()
    {
        return $this->belongsTo(Contract::class, 'contract_id', 'id');
    }

    public function exportable()
    {
        return $this->morphTo();
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    public function cost_debt()
    {
        return $this->belongsTo(CostDebt::class, 'cost_debt_id');
    }

    public function work()
    {
        return $this->belongsTo(Work::class, 'work_id', 'id');
    }

    public function contractable()
    {
        return $this->morphTo();
    }

    public function objectable()
    {
        return $this->morphTo();
    }
}

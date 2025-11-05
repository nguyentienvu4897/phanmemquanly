<?php

namespace App\Model\IncomeExpenditure;

use App\Contract;
use App\Employee;
use App\Model\Accounting\Account;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $bill_payment_id
 * @property int $customer_id
 * @property string $customer_code
 * @property string $customer_name
 * @property int $supplier_id
 * @property string $supplier_code
 * @property string $supplier_name
 * @property int $contractable_id
 * @property string $contract_code
 * @property string $contractable_type
 * @property float $payment_money_request
 * @property float $payment_money_approve
 * @property int $account_dept
 * @property float $payment_money_approve_exchange
 *
 * @property-read BillpaymentRequest $parent
 * @property-read Customer $customer
 * @property-read Supplier $supplier
 */
class BillPaymentDetail extends Model
{
    protected $fillable = [
        'bill_payment_id',
        'bill_payment_request_detail_id',
        'customer_id',
        'customer_code',
        'customer_name',
        'supplier_id',
        'supplier_code',
        'supplier_name',
        'employee_id',
        'employee_code',
        'employee_name',
        'contractable_id',
        'contract_code',
        'contractable_type',
        'payment_money_request',
        'payment_money_request_exchange',
        'payment_money_approve',
        'payment_money_approve_exchange',
        'account_dept',
        'type_contract_import',
        'is_payment_begin',
        'note',
        'diff_employee',
        'commission_month',
        'commission_quarter',
        'commission_bonus_quarter',
        'delivery_money',
        'other_cost',
        'payment_diff_employee',
        'payment_commission_month',
        'payment_commission_quarter',
        'payment_commission_bonus_quarter',
        'payment_delivery_money',
        'payment_other_cost',
        'money',
        'money_exchange',
        'work_id',
        'delivery_trip_accounting_id',
        'delivery_trip_accounting_code',
        'other_delivery_trip_accounting_id',
        'other_delivery_trip_accounting_code'
    ];

    public function bill_payment()
    {
        return $this->belongsTo(BillPayment::class, 'bill_payment_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }


    public function contractable()
    {
        return $this->morphTo();
    }

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_dept');
    }

    public function product_export_requests ()
    {
        return $this->hasMany(BillPaymentDetailProductExportRequest::class, 'bill_payment_detail_id', 'id');
    }

}

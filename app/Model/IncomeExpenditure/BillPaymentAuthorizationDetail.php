<?php

namespace App\Model\IncomeExpenditure;

use App\Contract;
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
 * @property int $contractable_id
 * @property string $contractable_type
 * @property string $contract_code
 * @property float $payment_money_request
 * @property float $payment_money_approve
 * @property int $account_dept
 * @property float $payment_money_approve_exchange
 * @property int $type_contract_import
 *
 * @property-read Customer $customer
 * @property-read Supplier $supplier
 */
class BillPaymentAuthorizationDetail extends Model
{
    protected $fillable = [
        'bill_payment_authorization_id',
        'bill_payment_request_detail_id',
        'contractable_id',
        'contract_code',
        'contractable_type',
        'type_contract_import',
        'payment_money_request',
        'payment_money_request_exchange',
        'payment_money_approve',
        'payment_money_approve_exchange',
        'note',
        'diff_employee',
        'commission_month',
        'commission_quarter',
        'commission_bonus_quarter',
        'delivery_money',
        'account_dept',
        
        'payment_diff_employee',
        'payment_commission_month',
        'payment_commission_quarter',
        'payment_commission_bonus_quarter',
        'payment_delivery_money',
        'account_number',
        'bank_name',
        'bank_branch',
        'employee_id',
        'employee_code',
        'employee_name',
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

//    public function contract()
//    {
//        return $this->belongsTo(Contract::class, 'contract_id', 'id');
//    }

    public function contractable()
    {
        return $this->morphTo();
    }

    public function product_export_requests ()
    {
        return $this->hasMany(BillPaymentAuthorizationDetailProductExportRequest::class, 'bill_payment_authorization_detail_id', 'id');
    }

}

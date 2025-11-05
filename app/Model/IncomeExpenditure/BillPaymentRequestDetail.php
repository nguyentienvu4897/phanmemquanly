<?php

namespace App\Model\IncomeExpenditure;

use App\Contract;
use App\Employee;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use App\Model\Warehouse\DeliveryTripAccounting;
use App\Model\Warehouse\OtherDeliveryTripAccounting;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $parent_id
 * @property int $customer_id
 * @property string $customer_code
 * @property string $customer_name
 * @property int $supplier_id
 * @property string $supplier_code
 * @property string $supplier_name
 * @property int $employee_id
 * @property string $employee_code
 * @property string $employee_name
 * @property int $contractable_id
 * @property string $contract_code
 * @property string $contractable_type
 * @property float $payment_money_request
 * @property float $payment_money_request_exchange
 * @property float $payment_money_approve
 * @property float $payment_money_approve_exchange
 * @property int $type_contract_import
 *
 * @property-read BillIncomeRequest $parent
 * @property-read Customer $customer
 * @property-read Supplier $supplier
 */
class BillPaymentRequestDetail extends Model
{
    protected $fillable = [
        'bill_payment_request_id',
        'customer_id',
        'customer_name',
        'customer_code',
        'supplier_id',
        'supplier_code',
        'supplier_name',
        'employee_id',
        'employee_code',
        'employee_name',
        'contractable_id',
        'contract_code',
        'contractable_type',
        'note',
        'type_contract_import',
        'payment_money_request',
        'payment_money_request_exchange',
        'payment_money_approve',
        'payment_money_approve_exchange',
        'payment_money_manage',
        'payment_money_manage_exchange',
        'payment_money_accountant_debt',
        'payment_money_accountant_debt_exchange',
        'payment_money_chief_accountant',
        'payment_money_chief_accountant_exchange',
        'is_payment_begin',
        'work_id',

        // 12/8/23
        'delivery_trip_id',
        'delivery_trip_code',
        'other_delivery_trip_id',
        'other_delivery_trip_code',
        'delivery_trip_accounting_id',
        'delivery_trip_accounting_code',
        'other_delivery_trip_accounting_id',
        'other_delivery_trip_accounting_code',
        'total_cost_transition',
        'need_payment'
    ];

    public function bill_payment_request()
    {
        return $this->belongsTo(BillPaymentRequest::class, 'bill_payment_request_id', 'id');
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

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function contractable()
    {
        return $this->morphTo();
    }

    public function product_export_requests()
    {
        return $this->hasMany(BillPaymentRequestDetailProductExportRequest::class, 'bill_payment_request_detail_id', 'id');
    }

    public function delivery_trip_accounting() {
        return $this->belongsTo(DeliveryTripAccounting::class, 'delivery_trip_accounting_id');
    }

    public function other_delivery_trip_accounting() {
        return $this->belongsTo(OtherDeliveryTripAccounting::class, 'other_delivery_trip_accounting_id');
    }
}

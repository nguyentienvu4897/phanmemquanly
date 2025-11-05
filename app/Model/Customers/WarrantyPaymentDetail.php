<?php

namespace App\Model\Customers;

use App\Contract;
use App\Employee;
use App\Model\Accounting\Account;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use Illuminate\Database\Eloquent\Model;

class WarrantyPaymentDetail extends Model
{
    protected $fillable = [
        'warranty_payment_id',
        'warranty_payment_request_id',
        'customer_id',
        'customer_code',
        'customer_name',
        'description',
        'costtable_type',
        'costtable_id',
        'warranty_report_code',
        'note',
        'payment_money_request',
        'payment_money',
        'payment_money_request_exchange',
        'payment_money_approve',
        'payment_money_approve_exchange',
        'account_dept',
        'cost_debt_id',
        'work_id',
        
    ];

    public function warranty_payment()
    {
        return $this->belongsTo(WarrantyPayment::class, 'warranty_payment_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }
}

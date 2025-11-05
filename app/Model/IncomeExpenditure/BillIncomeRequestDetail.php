<?php

namespace App\Model\IncomeExpenditure;

use App\Employee;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $parent_id
 * @property int $customer_id
 * @property int $supplier_id
 * @property int $objectable_id
 * @property string $objectable_type
 * @property float $income_money_request
 *
 * @property-read BillIncomeRequest $parent
 * @property-read Customer $customer
 * @property-read Supplier $supplier
 */
class BillIncomeRequestDetail extends Model
{
    protected $fillable = [
        'parent_id',
        'customer_id',
        'supplier_id',
        'employee_id',
        'objectable_id',
        'objectable_type',
        'note',
        'income_money_request',
        'income_money_request_exchange',
'income_money',
        'note',
        'is_income_begin',

    ];

    public function parent()
    {
        return $this->belongsTo(BillIncomeRequest::class, 'parent_id', 'id');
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

    public function objectable()
    {
        return $this->morphTo();
    }

    public function product_export_requests ()
    {
        return $this->hasMany(BillIncomeRequestDetailProductExportRequest::class, 'bill_income_request_detail_id', 'id');
    }
}

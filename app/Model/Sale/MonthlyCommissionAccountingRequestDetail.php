<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MonthlyCommissionAccountingRequestDetail extends Model
{
    protected $fillable = [
        'parent_id',
        'request_id',
        'contractable_id',
        'contractable_type',
        'contractable_code',
        'customer_id',
        'customer_name',
        'customer_code',
        'product_export_id',
        'product_export_code',
        'product_export_request_id',
        'product_export_request_code',
        'borrow_sell_request_id',
        'borrow_sell_request_code',
        'borrow_sell_id',
        'borrow_sell_code',
        'amount_commission_condition',
        'amount_paid',
        'monthly_commission_balance'
    ];

    /**
     * @return HasMany
     */
    public function employees()
    {
        return $this->hasMany(MonthlyCommissionAccountingRequestDetailEmployee::class, 'request_detail_id');
    }
}

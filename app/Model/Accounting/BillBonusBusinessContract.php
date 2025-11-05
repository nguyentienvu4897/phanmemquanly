<?php

namespace App\Model\Accounting;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

/**
 *
 *
 */
class BillBonusBusinessContract extends Model
{
    protected $table = 'bill_bonus_business_contracts';

    protected $fillable = [
        'parent_id',
        'contract_id',
        'contract_code',
        'type',
        'employee_id',
        'employee_name',
        'employee_code',
        'customer_id',
        'customer_name',
        'settlement_number',
        'month_bonus_number',
        'quarterly_bonus_percent',
        'quarterly_bonus_number',
        'total_bonus',
        'after_commission_percent',
        'contract_type'
    ];

    /**
     * Relationship with the parent business.
     */
    public function parent()
    {
        return $this->belongsTo(BillBonusBusiness::class, 'parent_id');
    }
}

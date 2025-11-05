<?php

namespace App\Model\Customers\WrSupportAccounting;

use App\Employee;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class WrSupportAccountingDepartmentDetail extends Model
{

    protected $fillable = [
        'wr_support_accounting_id',
        'wr_support_accounting_department_id',
        'contractable_type',
        'contractable_id',
        'type',
        'commission_sale_percent',
        'month_percent',
        'after_commission_percent',
        'diff_employee_percent',
        'diff_part_lead_percent',
        'diff_department_deputy_percent',
        'diff_department_lead_percent',

        'month_employee_percent',
        'month_part_lead_percent',
        'month_department_lead_percent',
        'month_department_deputy_percent',
    ];

    /**
     * @return MorphTo
     */
    public function contractable()
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo
     */
    public function wr_support_accounting_department ()
    {
        return $this->belongsTo(WrSupportAccountingDepartment::class, 'wr_support_accounting_department_id', 'id');
    }
}

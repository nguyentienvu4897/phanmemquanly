<?php

namespace App\Model\Sale;

use App\Employee;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SupportAccountingDepartmentDetail extends Model
{

    protected $fillable = [
        'support_accounting_id',
        'support_accounting_department_id',
        'contractable_type',
        'contractable_id',
        'type',
        'commission_sale_percent',
        'month_percent',
        'after_commission_percent',
        'diff_employee_percent',
        'diff_part_lead_percent',
        'diff_department_lead_percent',
        'profit_after_regulation_percent',
        'profit_after_regulation_amount'

    ];

    /**
     * @return MorphTo
     */
    public function contractable()
    {
        return $this->morphTo();
    }

    public function support_accounting_department ()
    {
        return $this->belongsTo(SupportAccountingDepartment::class, 'support_accounting_department_id', 'id');
    }
}

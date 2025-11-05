<?php

namespace App\Model\Sale;

use App\Employee;
use App\Model\Common\Part;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SettlementContractEmployee extends Model
{

    protected $fillable = [
        'settlement_contract_id',
        'settlement_tab_id',
        "settlement_contract_department_id",
        "contractable_id",
        "contractable_type",

        "employee_id",
        "employee_name",
        "employee_code",
        "is_main",
        "commission_sale_percent",
        "commission_sale",
        "part_id"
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
    public function support_accounting_department()
    {
        return $this->belongsTo(SupportAccountingDepartment::class, 'support_accounting_department_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    /**
     * @return BelongsTo
     */
    public function part()
    {
        return $this->belongsTo(Part::class, 'part_id', 'id');
    }
}

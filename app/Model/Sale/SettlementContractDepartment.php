<?php

namespace App\Model\Sale;


use App\Model\Common\Department;
use App\Model\Common\Regulation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SettlementContractDepartment extends Model
{

    protected $fillable = [
        "settlement_contract_id",
        'settlement_tab_id',
        'settlement_contract_detail_id',
        'firm_settlement_contract_detail_id',
        'wr_settlement_contract_detail_id',
        "contractable_id",
        "contractable_type",

        "objectable_id",
        "objectable_type",
        "objectable_name",
        "department_id",
        'receive_percent',
        "is_main",
        "commission_sale_percent",
        "commission_sale",
        "commission_get_percent",
        "commission_get",

        "month_percent",
        "after_commission_percent",

        "month_employee_percent",
        "month_part_lead_percent",
        "month_department_lead_percent",
        "month_employee_amount",
        "month_part_lead_amount",
        "month_department_lead_amount",

        "after_settlement_employee_percent",
        "after_settlement_part_lead_percent",
        "after_settlement_department_lead_percent",
        "after_settlement_employee_amount",
        "after_settlement_part_lead_amount",
        "after_settlement_department_lead_amount",

        "diff",
        "diff_employee_percent",
        "diff_part_lead_percent",
        "diff_department_lead_percent",
        "diff_employee_amount",
        "diff_part_lead_amount",
        "diff_department_lead_amount",
        "regulation_id",
        "month_type",
        "risk_fund_percent",
        "risk_fund_amount",
    ];

    /**
     * @return MorphTo
     */
    public function contractable()
    {
        return $this->morphTo();
    }

    public function objectable()
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo
     */
    public function regulation()
    {
        return $this->belongsTo(Regulation::class);
    }

    /**
     * @return HasMany
     */
    public function employees()
    {
        return $this->hasMany(SettlementContractEmployee::class);
    }

    /**
     * @return BelongsTo
     */
    public function department_root()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }
}

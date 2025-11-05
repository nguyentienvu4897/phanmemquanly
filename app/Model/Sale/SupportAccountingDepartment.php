<?php

namespace App\Model\Sale;


use App\Model\Common\Department;
use App\Model\Common\Regulation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SupportAccountingDepartment extends Model
{

    protected $fillable = [
        "support_accounting_id",
        "contractable_id",
        "contractable_type",

        "objectable_id",
        "objectable_type",
        "objectable_name",
        "department_id",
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
        'pre_deposit_fund_before_export_percent',
        'pre_deposit_fund_before_export_amount',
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

    /**
     * @return HasMany
     */
    public function employees()
    {
        return $this->hasMany(SupportAccountingEmployee::class, 'support_accounting_department_id');
    }

    /**
     * @return HasMany
     */
    public function details()
    {
        return $this->hasMany(SupportAccountingDepartmentDetail::class, 'support_accounting_department_id');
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
     * @return BelongsTo
     */
    public function department_root()
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    /**
     * @param $request
     * @return Builder[]|Collection
     */
    public static function getSupportAccountingDepartment($request)
    {
        $query = SupportAccountingDepartment::query()
            ->with(['contractable' => function ($q) {
                $q->select(['id', 'cost_before_vat', 'status', 'created_by'])
                ->with(['employee_create']);
            }, 'objectable.lead'])
            ->select(['id','support_accounting_id', 'objectable_id', 'objectable_type', 'contractable_id', 'contractable_type', 'department_id'])
            ->where('objectable_type', Department::class);

        if ($request->department_id) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->company_id) {
            $query->whereHas('department_root', function ($q) use ($request) {
                $q->where('company_id', $request->company_id);
            });
        }

        return  $query->get();
    }
}

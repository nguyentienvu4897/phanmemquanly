<?php

namespace App\Model\Sale\Firm\SupportAccounting;


use App\Model\Common\Department;
use App\Model\Common\Regulation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class FirmSupportAccountingDepartment extends Model
{

    protected $fillable = [
        "firm_support_accounting_id",
        "contractable_id",
        "contractable_type",

        "objectable_id",
        "objectable_type",
        "objectable_name",
        "department_id",
        "is_main",
        "commission_sale_percent",
        "commission_sale",

        "month_percent",
        "month_amount",

        "month_employee_percent",
        "month_employee_amount",
        "month_part_lead_percent",
        "month_part_lead_amount",
        "month_department_deputy_percent",
        "month_department_deputy_amount",
        'month_department_lead_percent',
        'month_department_lead_amount',

        'after_commission_percent',
        'after_settlement_amount',

        "after_settlement_employee_percent",
        "after_settlement_employee_amount",
        "after_settlement_part_lead_percent",
        "after_settlement_part_lead_amount",
        "after_settlement_department_deputy_percent",
        "after_settlement_department_deputy_amount",
        'after_settlement_department_lead_percent',
        'after_settlement_department_lead_amount',

        "diff",
        "diff_employee_percent",
        "diff_employee_amount",
        "diff_part_lead_percent",
        "diff_part_lead_amount",
        "diff_department_deputy_percent",
        "diff_department_deputy_amount",
        'diff_department_lead_percent',
        'diff_department_lead_amount',
        "regulation_id",
        "month_type",
        "risk_fund_percent",
        "risk_fund_amount",
    ];

    protected $appends = ['after_commission_amount'];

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
        return $this->hasMany(FirmSupportAccountingEmployee::class);
    }

    /**
     * @return HasMany
     */
    public function details()
    {
        return $this->hasMany(FirmSupportAccountingDepartmentDetail::class);
    }

    /**
     * @return HasOne
     */
    public function approved()
    {
        return $this->hasOne(FirmSupportAccountingDepartmentDetail::class)->where('type', 3);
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
        $query = FirmSupportAccountingDepartment::query()
            ->with([
                'contractable' => function ($q) {
                    $q->select(['id', 'cost_before_vat', 'status', 'created_by'])
                        ->with(['employee_create']);
                },
                'objectable.lead'
            ])
            ->select([
                'id',
                'support_accounting_id',
                'objectable_id',
                'objectable_type',
                'contractable_id',
                'contractable_type',
                'department_id'
            ])
            ->where('objectable_type', Department::class);

        if ($request->department_id) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->company_id) {
            $query->whereHas('department_root', function ($q) use ($request) {
                $q->where('company_id', $request->company_id);
            });
        }

        return $query->get();
    }

    /**
     * @return mixed
     */
    public function getAfterCommissionAmountAttribute() {
        return $this->after_settlement_amount;
    }
}

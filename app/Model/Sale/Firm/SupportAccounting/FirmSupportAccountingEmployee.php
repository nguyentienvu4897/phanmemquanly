<?php

namespace App\Model\Sale\Firm\SupportAccounting;

use App\Employee;
use App\Model\Common\Part;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\DB;

class FirmSupportAccountingEmployee extends Model
{

    protected $fillable = [
        'firm_support_accounting_id',
        "firm_support_accounting_department_id",
        "contractable_id",
        "contractable_type",

        "employee_id",
        "employee_name",
        "employee_code",

        "is_main",
        "commission_sale_percent",
        "commission_sale",
        'month_percent',
        'month_amount',
        'after_commission_percent',
        'after_commission_amount',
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
    public function firm_support_accounting_department()
    {
        return $this->belongsTo(FirmSupportAccountingDepartment::class, 'firm_support_accounting_department_id', 'id');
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

    /**
     * @param $request
     * @param array $permissions
     * @return Builder[]|Collection
     */
    public static function getSupportAccountingEmployee($request, array $permissions = ['is_all_company' => false, 'is_company' => false, 'is_department' => false, 'is_part' => false]) {
        $query = FirmSupportAccountingEmployee::query()->with(['employee.info.department'])
            ->select([
                'id',
                'support_accounting_id',
                'support_accounting_department_id',
                'employee_id',
                'employee_name',
                'employee_code',
                'is_main',
                'contractable_id',
                'contractable_type'
            ]);
//            ->whereHas('support_accounting_department', function ($sql) {
//                $sql->where('objectable_type', Department::class);
//            });

        if ($permissions['is_all_company']) {
        } else {
            if ($permissions['is_company']) {
                $query->whereHas('employee.info', function ($sql) use ($request) {
                    $sql->where('company_id', auth()->user()->info->company_id);
                });
            } else {
                if ($permissions['is_department']) {
                    $query->whereHas('employee.info', function ($sql) use ($request) {
                        $sql->where('department_id', auth()->user()->info->department_id);
                    });
                } else {
                    if ($permissions['is_part']) {
                        $query->whereHas('employee.info', function ($sql) use ($request) {
                            $sql->where('part_id', auth()->user()->info->part_id);
                        });
                    } else {
                        $query->where('employee_id', auth()->user()->id);
                    }
                }
            }
        }

        if ($request->company_id) {
            $query->whereHas('employee.info', function ($sql) use ($request) {
                $sql->where('company_id', $request->company_id);
            });
        }

        if ($request->department_id) {
            $query->whereHas('employee.info', function ($sql) use ($request) {
                $sql->where('department_id', $request->department_id);
            });
        }

        if ($request->part_id) {
            $query->whereHas('employee.info', function ($sql) use ($request) {
                $sql->where('part_id', $request->department_id);
            });
        }

        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }
        return $query->get();
    }

    public static function getForRevenueCommission()
    {
        return FirmSupportAccountingEmployee::query()->from('support_accounting_employees as spe')
        ->select([
            'spe.employee_id',
            'spe.commission_sale_percent as commission_sale_percent_employee',
            'spd.department_id',
            'spd.commission_sale_percent as commission_sale_percent_department',
            'sp.product_export_id',
            'sp.borrow_sell_id',
            'sp.contractable_id',
            'sp.contractable_type',
            DB::raw("CONCAT(sp.contractable_id,'-',sp.contractable_type,'-',spd.department_id) as key_department"),
            DB::raw("CONCAT(sp.contractable_id,'-',sp.contractable_type,'-',spe.employee_id,'-',spd.department_id) as key_group")
        ])
        ->leftJoin('support_accounting_departments as spd', 'spe.support_accounting_department_id', '=', 'spd.id')
        ->leftJoin('support_accounting as sp', 'spe.support_accounting_id', '=', 'sp.id')
        ->get()->groupBy('key_group');
    }
}

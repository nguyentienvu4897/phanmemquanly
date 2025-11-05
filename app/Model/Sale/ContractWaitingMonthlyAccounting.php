<?php

namespace App\Model\Sale;

use App\Model\Common\Department;
use App\Services\Sale\ContractWaitingMonthlyAccountingService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ContractWaitingMonthlyAccounting extends Model
{
    use SoftDeletes;

    protected $table = 'contract_waiting_monthly_accounting';

    protected $fillable = [
        'contractable_id',
        'contractable_type',
        'contractable_code',
        'customer_id',
        'customer_name',
        'customer_code',
        'employee_id',
        'employee_name',
        'product_export_id',
        'product_export_code',
        'product_export_request_id',
        'product_export_request_code',
        'valid_date',
        'method_calculate_accounting',
        'amount_commission_condition',
        'company_id',
        'department_id',
        'part_id'
    ];

    protected $dates = ['created_at', 'updated_at', 'valid_date'];

    /**
     * @return BelongsTo
     */
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * @return MorphTo
     */
    public function contractable()
    {
        return $this->morphTo();
    }

    /**
     * @param $request
     * @return Builder
     */
    public static function searchByFilter($request)
    {
        $query = self::query()
            ->select(ContractWaitingMonthlyAccountingService::getSelectRaw("contract_waiting_monthly_accounting"))
            ->with('contractable', 'department')
            ->whereNotIn('id', function ($query) {
                $query->select('request_id')->from('monthly_commission_accounting_request_details');
            });

        $user = Auth::user();

        if ($user->can('Xem danh sách theo tổng công ty')) {

        } elseif ($user->can('Xem danh sách theo công ty')) {
            $query->where('company_id', $user->info->company_id);
        } elseif ($user->can('Xem danh sách theo phòng ban')) {
            $query->where('department_id', $user->info->department_id);
        } elseif ($user->can('Xem danh sách theo bộ phận')) {
            $query->where('part_id', $user->info->part_id);
        } elseif (empty($request->employee)) {
            $query->where('employee_id', $user->id);
        }

        if (!empty($request->company)) {
            $query->where('company_id', $request->company);
        }

        if (!empty($request->department)) {
            $query->where('department_id', $request->department);
        }

        if (!empty($request->part)) {
            $query->where('part_id', $request->part);
        }

        if (!empty($request->employee)) {
            $query->where('employee_id', $request->employee);
        }

        if (!empty($request->customer)) {
            $query->where('customer_id', $request->customer);
        }

        if (!empty($request->contractable_code)) {
            $query->where('contractable_code', $request->contractable_code);
        }

        if (!empty($request->product_export_code)) {
            $query->where('product_export_code', $request->product_export_code);
        }

        if (!empty($request->product_export_request_code)) {
            $query->where('product_export_request_code', $request->product_export_request_code);
        }

        if (empty($request->get('order'))) {
            $query->orderBy('valid_date', 'DESC');
        }

        return $query->havingRaw(DB::raw("ROUND(sum_has_3524 - sum_debt_3524) > 0 AND amount_paid >= amount_commission_condition"));
    }
}

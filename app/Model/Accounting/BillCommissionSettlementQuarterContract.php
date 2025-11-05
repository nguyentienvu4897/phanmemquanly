<?php

namespace App\Model\Accounting;

use App\Contract;
use App\Model\Sale\ProjectContract;
use App\Model\Sale\ServiceContract;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class BillCommissionSettlementQuarterContract extends Model
{
    protected $fillable = [
        'bill_commission_settlement_quarter_employee_id',
        'bill_commission_settlement_quarter_employee_create_contract_id',
        'contractable_id',
        'contractable_type',
        'actual_sale',
        'diff_employee_amount',
        'commission_cost',
        'commission_month_contract',
        'commission_month_employee',
        'commission_quarter_contract',
        'commission_quarter_employee',
        'sum_commission_contract',
        'sum_commission_employee',
        'commission_bonus_contract',
        'commission_bonus_employee',
        'customer_id',
        'customer_name',
        'customer_code',
        'exportable_id',
        'exportable_type',
        'exportable_code',
        'date_accounting'
    ];


    public function bill_commission_settlement_quarter_employee()
    {
        return $this->belongsTo(BillCommissionSettlementQuarterEmployee::class, 'bill_commission_settlement_quarter_employee_id', 'id');
    }

    public function bill_commission_settlement_quarter_employee_create_contract()
    {
        return $this->belongsTo(BillCommissionSettlementQuarterEmployeeCreateContract::class, 'bill_commission_settlement_quarter_employee_create_contract_id', 'id');
    }


    public function contractable()
    {
        return $this->morphTo();
    }

    public function exportable()
    {
        return $this->morphTo();
    }

    public static function getSummaryDetail($request, $bill_commission_settlement_quarter_employee_ids)
    {
        $query = BillCommissionSettlementQuarterContract::query()->with(['contractable', 'bill_commission_settlement_quarter_employee'])
            ->select([
                'bill_commission_settlement_quarter_employee_id',
                DB::raw('SUM(actual_sale) as sum_actual_sale'),
                DB::raw('SUM(diff_employee_amount) as sum_diff_employee_amount'),
                DB::raw('SUM(commission_month_contract) as sum_commission_month_contract'),
                DB::raw('SUM(commission_month_employee) as sum_commission_month_employee'),
                DB::raw('SUM(commission_quarter_contract) as sum_commission_quarter_contract'),
                DB::raw('SUM(commission_quarter_employee) as sum_commission_quarter_employee'),
                DB::raw('SUM(sum_commission_contract) as sum_commission_contract'),
                DB::raw('SUM(sum_commission_employee) as sum_commission_employee'),
                DB::raw('SUM(commission_bonus_contract) as sum_commission_bonus_contract'),
                DB::raw('SUM(commission_bonus_employee) as sum_commission_bonus_employee'),
                DB::raw('SUM(diff_employee_amount + sum_commission_employee + commission_bonus_employee) as sum_income_quarter'),
            ])
            ->whereIn('bill_commission_settlement_quarter_employee_id', $bill_commission_settlement_quarter_employee_ids);
        if ($request->contract_code) {
            $query->whereHasMorph('contractable', [Contract::class, ServiceContract::class, ProjectContract::class], function ($sql) use ($request) {
                $sql->where('code', $request->contract_code);
            });
        }
        if ($request->customer_id) {
            $query->whereHasMorph('contractable', [Contract::class, ServiceContract::class, ProjectContract::class], function ($sql) use ($request) {
                $sql->where('customer_id', $request->customer_id);
            });
        }

        return $query->first()->toArray();

    }


}

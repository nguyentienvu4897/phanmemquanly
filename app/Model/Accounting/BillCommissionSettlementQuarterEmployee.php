<?php

namespace App\Model\Accounting;

use App\Employee;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;


class BillCommissionSettlementQuarterEmployee extends Model
{
    protected $fillable = [
        'bill_commission_settlement_quarter_id',
        'employee_id',
        'sum_actual_sale',
        'sum_diff_employee_amount',
        'sum_commission_cost',
        'sum_commission_month_contract',
        'sum_commission_month_employee',
        'sum_commission_quarter_contract',
        'sum_commission_quarter_employee',
        'sum_commission_employee',
        'sum_commission_contract',
        'progressive_rule_percent',
        'progressive_offer_percent',
        'progressive_approval_percent',
        'sum_commission_bonus_contract',
        'sum_commission_bonus_employee',
        'sum_income_quarter',
        'employee_company_id',
        'employee_department_id',
        'employee_part_id'
    ];


    public function bill_commission_settlement_quarter()
    {
        return $this->belongsTo(BillCommissionSettlementQuarter::class, 'bill_commission_settlement_quarter_id', 'id');
    }


    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function contracts ()
    {
        return $this->hasMany(BillCommissionSettlementQuarterContract::class, 'bill_commission_settlement_quarter_employee_id', 'id');
    }

    public function employee_create_contracts()
    {
        return $this->hasMany(BillCommissionSettlementQuarterEmployeeCreateContract::class, 'bill_commission_settlement_quarter_employee_id', 'id');
    }

    public static function getSummaryCommissionSettlementQuarter($request, $permissions = [], $group_employee = true, $type_return = 'collection')
    {
        $query = BillCommissionSettlementQuarterEmployee::query()
            ->with(['employee.info.department', 'bill_commission_settlement_quarter', 'contracts']);
        if ($group_employee) {
            $query->addSelect([
                '*',
                DB::raw('SUM(sum_actual_sale) as sum_actual_sale'),
                DB::raw('SUM(sum_diff_employee_amount) as sum_diff_employee_amount'),
                DB::raw('SUM(sum_commission_month_contract) as sum_commission_month_contract'),
                DB::raw('SUM(sum_commission_month_employee) as sum_commission_month_employee'),
                DB::raw('SUM(sum_commission_quarter_contract) as sum_commission_quarter_contract'),
                DB::raw('SUM(sum_commission_quarter_employee) as sum_commission_quarter_employee'),
                DB::raw('SUM(sum_commission_contract) as sum_commission_contract'),
                DB::raw('SUM(sum_commission_employee) as sum_commission_employee'),
                DB::raw('SUM(sum_commission_bonus_contract) as sum_commission_bonus_contract'),
                DB::raw('SUM(sum_commission_bonus_employee) as sum_commission_bonus_employee'),
                DB::raw('SUM(sum_income_quarter) as sum_income_quarter'),
                DB::raw('AVG(progressive_approval_percent) as progressive_approval_percent')
            ])->groupBy('employee_id');
        }
        $query->whereHas('bill_commission_settlement_quarter', function ($sql) use ($permissions, $request) {
            $sql->where('status', BillCommissionSettlementQuarter::STATUS_CREATED);
        });

        if ($permissions['is_all_company']) {
        } else if ($permissions['is_company']) {
            $query->where('employee_company_id', auth()->user()->info->company_id);
        } else if ($permissions['is_department']) {
            $query->where('employee_department_id', auth()->user()->info->department_id);
        } else if ($permissions['is_part']) {
            $query->where('employee_part_id', auth()->user()->info->part_id);
        } else {
            $query->where('employee_id', auth()->user()->id);
        }

        if ($request->company_id || $request->department_id || $request->part_id) {
            if ($request->company_id) {
                $query->where('employee_company_id', $request->company_id);
            }
            if ($request->department_id) {
                $query->where('employee_department_id', $request->department_id);
            }
            if ($request->part_id) {
                $query->where('employee_part_id', $request->part_id);
            }
        }

        if ($request->date_from) {
            $query->whereHas('bill_commission_settlement_quarter', function ($sql) use ($request) {
                $date_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
                $sql->where('date_accounting', '>=',$date_from);
            });
        }
        if ($request->date_to) {
            $query->whereHas('bill_commission_settlement_quarter', function ($sql) use ($request) {
                $date_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
                $sql->where('date_accounting', '<=', $date_to);
            });
        }
        if ($request->employee_id) {
            $query->where('employee_id', $request->employee_id);
        }
        if ($request->money_from) {
            $money_from = str_replace(',', '', $request->money_from);
            $query->where('sum_income_quarter', '>=', $money_from);
        }
        if ($request->money_to) {
            $money_to = str_replace(',', '', $request->money_to);
            $query->where('sum_income_quarter', '<=' ,$money_to);
        }

        $query->orderBy('employee_department_id', 'desc');

        if ($type_return == 'paginate') {
            return $query->paginate($request->per_page, '*', 'page', $request->current_page);
        }
        return $query->get();
    }

    


}

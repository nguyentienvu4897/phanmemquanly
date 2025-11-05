<?php

namespace App\Model\Accounting;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Model\Common\Department;
use App\Model\IncomeExpenditure\BillAdjustDept;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\Sale\Customer;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 *
 */
class ClosingEntry extends BaseModel
{
    protected $fillable = [
        'code',
        'year',
        'to_date',
        'date_accounting',
        'department_id',
        'note',
        'sum_money_debt',
        'created_by',
        'updated_by',
        'has_invoice'
    ];

    public function details()
    {
        return $this->hasMany(ClosingEntryDetail::class, 'parent_id', 'id');
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }


    public static function searchByFilter($request)
    {
        $query = ClosingEntry::query();
        $auth_user = auth()->user();
        
        $auth_user_info = $auth_user->info;
        if ($auth_user->can('Xem kết chuyển chi phí phải trả theo tổng công ty')) {

        } elseif ($auth_user->can('Xem kết chuyển chi phí phải trả theo công ty')) {
            $departments = Department::getForSelect(true);
            $departmentIds = $departments->pluck('id')->toArray();
            $query->whereIn('department_id', $departmentIds);
        } else {
            $query->where('created_by', $auth_user->id);
        }

        if ($request->code) {
            $query->where('code', 'like',"%$request->code%");
        }

        if ($request->year) {
            $query->where('name', $request->year);
        }

        if ($request->to_date) {
            $query->where('to_date', $request->to_date);
        }

        if ($request->date_accounting) {
            $query->where('to_date', $request->date_accounting);
        }

        if ($request->startDate) {
            $query->where('created_at', '>=', $request->startDate);
        }

        if ($request->endDate) {
            $query->where('created_at', '<=', $request->endDate);
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->updated_by) {
            $query->where('updated_by', $request->updated_by);
        }

        if ($request->department_id) {
            $query->where('department_id', $request->department_id);
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query;
    }

    public function canDelete ()
    {
        $account_detail = AccountDetail::query()->where('work_id', $this->id)->first();
        if ($account_detail) return false;
        return true;
    }

    public static function generateCode($year)
    {
        $auth = auth()->user();
        $company_code = $auth->info->company->code ?? '';
        $prefix_code = $company_code . '.' . 'KCCPPT' . $year . '.';
        return autoGenerateCode(5, $prefix_code, ClosingEntry::class);
    }

    public static function getDataForEdit($id)
    {
        return ClosingEntry::query()->with('details')
            ->where('id', $id)->first();
    }

    public function saveDetails($details)
    {
        $sum = 0;
        foreach ($details as $detail) {
            $sum += $detail['debt_money'];
            ClosingEntryDetail::create([
                'parent_id' => $this->id,
                'work_id' => $detail['work_id'],
                'debt_money' => $detail['debt_money'] ?? 0
            ]);
        }
        $this->sum_money_debt = $sum;
        $this->save();
    }




}

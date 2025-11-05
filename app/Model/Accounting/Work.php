<?php

namespace App\Model\Accounting;

use App\BaseModel;
use App\Contract;
use App\Employee;
use App\Model\IncomeExpenditure\BillIncome;
use App\Model\Sale\Customer;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 *
 */
class Work extends BaseModel
{
    protected $fillable = [
        'code',
        'name',
        'note',
        'status',
        'created_by',
        'updated_by',
    ];


    public static function searchByFilter($request)
    {
        $query = Work::query();

        if ($request->code) {
            $query->where('code', 'like',"%$request->code%");
        }

        if ($request->name) {
            $query->where('name', 'like',"%$request->name%");
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->created_by) {
            $query->where('created_by', $request->created_by);
        }

        if ($request->updated_by) {
            $query->where('updated_by', $request->updated_by);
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

    public static function getForSelect()
    {
        return Work::query()->select('id', DB::raw("CONCAT(code, ' - ', name) as codename"), 'name', 'code')->where('status', 1)->get();
    }

    public static function getByCode()
    {
        return Work::query()->pluck('id', 'code')->toArray();
    }

    public static function getForEmployeeSelect()
    {
        return Work::query()->select('id', 'name', 'code')
            ->where('status', 1)
            ->whereIn('code', ['TTHHD','TNST','TNSQ','TT','TVC'])->get();
    }

    public static function getForPayment () {
        return Work::query()->select('id', 'name', 'code')
        ->where('status', 1)
        ->whereIn('id', [1,2])->get();
    }



}

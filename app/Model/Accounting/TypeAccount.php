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

/**
 *
 */
class TypeAccount extends BaseModel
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
        $query = TypeAccount::query()->with(['employee_create', 'employee_update']);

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

    public static function getByCode()
    {
        return TypeAccount::query()->pluck('id', 'code')->toArray();
    }

    public function canDelete ()
    {
        $exists = Account::query()->where('type', $this->id)->first();
        if ($exists) return false;
        return true;
    }

    public static function getForSelect()
    {
        return TypeAccount::query()->select('id', 'name', 'code')->where('status', 1)->get();
    }

    public function createHistories ($version_id, $column, $old_value, $new_value, $action)
    {

        $history = new TypeAccountHistory();
        $history->type_account_id = $this->id;
        $history->version_id = $version_id;
        $history->column_name = $column;
        $history->old_value = $old_value;
        $history->new_value = $new_value;
        $history->action = $action;
        $history->save();
    }



}

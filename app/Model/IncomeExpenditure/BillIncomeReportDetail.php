<?php

namespace App\Model\IncomeExpenditure;

use App\Model\Accounting\Account;
use App\Model\Sale\Customer;
use App\Model\Sale\Supplier;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * @property int $parent_id
 * @property int $customer_id
 * @property int $supplier_id
 * @property int $objectable_id
 * @property string $objectable_type
 * @property float $money
 * @property float $money_exchange
 * @property float $account_has
 * @property string $note
 * @property float $money_adjusted_exchange
 * @property float $money_adjusted
 * @property int $export_requestable_id
 * @property string $export_requestable_code
 * @property string $export_requestable_type
 * @property int $is_begin
 *
 * @property-read BillIncomeReport $parent
 * @property-read Customer $customer
 * @property-read Supplier $supplier
 */
class BillIncomeReportDetail extends Model
{
    protected $fillable = [
        'parent_id',
        'customer_id',
        'supplier_id',
        'objectable_id',
        'objectable_type',
        'object_code',
        'money',
        'money_exchange',
        'account_has',
        'note',
        'money_adjusted',
        'money_adjusted_exchange',
        'export_requestable_id',
        'export_requestable_code',
        'export_requestable_type',
        'is_begin'
    ];

    public function parent()
    {
        return $this->belongsTo(BillIncomeReport::class, 'parent_id', 'id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'id');
    }

    public function objectable()
    {
        return $this->morphTo();
    }

    public function export_requestable()
    {
        return $this->morphTo();
    }

    public static function searchByFilter($request)
    {
        $account_ids = Account::query()->whereIn('identify_number', [1311, 1312])->pluck('id')->toArray();
        $company_id = auth()->user()->info->company_id;
        $query = self::query()
            ->with('parent', 'parent.bank', 'parent.employee_create', 'customer')
            ->whereHas('parent', function($sql) {
                $sql->where('status', BillIncomeReport::STATUS_CREATED);
            })
            ->whereHas('parent.employee_create.info', function($sql) use ($company_id) {
                $sql->where('company_id', $company_id);
            })
            ->whereIn('account_has', $account_ids);

        $parent_query = BillIncomeReport::query()->where('status', BillIncomeReport::STATUS_CREATED);
        $run_parent_query = false;

        if ($request->startDate) {
            $run_parent_query = true;
            $parent_query->whereDate('date_accounting', '>=', $request->startDate);
        }

        if ($request->endDate) {
            $run_parent_query = true;
            $parent_query->whereDate('date_accounting', '<=', $request->endDate);
        }

        if ($request->created_by) {
            $run_parent_query = true;
            $parent_query->where('created_by', $request->created_by);
        }

        if ($request->code) {
            $run_parent_query = true;
            $parent_query->where('code', 'like', "%$request->code%");
        }

        if ($request->bank) {
            $run_parent_query = true;
            $parent_query->whereHas('bank', function ($q) use ($request) {
                $q->where('code', 'like', '%' . $request->bank . '%')
                    ->orWhere('name', 'like', '%' . $request->bank . '%');
            });
        }

        if ($request->account_number) {
            $run_parent_query = true;
            $parent_query->where('account_number', 'like', '%' . $request->account_number . '%');
        }

        if ($run_parent_query) {
            $parent_ids = $parent_query->pluck('id')->toArray();
            $query->whereIn('parent_id', $parent_ids);
        }

        if ($request->customer) {
            $query->where('customer_id', $request->customer);
        }

        if ($request->note) {
            $query->where('note', 'like', "%$request->note%");
        }

        if ($request->money_from) {
            $query->where('money_exchange', '>=', floatValue($request->money_from));
        }

        if ($request->money_to) {
            $query->where('money_exchange', '<=', floatValue($request->money_to));
        }

        if ($request->adjusted) {
            if ($request->adjusted == 2) {
                $query->whereRaw(DB::raw('money_exchange > COALESCE(money_adjusted_exchange, 0)'));
            } elseif ($request->adjusted == 1) {
                $query->whereRaw(DB::raw('COALESCE(money_adjusted_exchange, 0) >= money_exchange '));
            }
        }

        if (empty($request->get('order'))) {
            $query->orderBy('created_at', 'DESC');
        }

        return $query;
    }
}

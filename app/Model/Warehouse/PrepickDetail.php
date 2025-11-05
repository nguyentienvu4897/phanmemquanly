<?php

namespace App\Model\Warehouse;

use App\Model\Common\Company;
use App\Model\Common\Config;
use App\Model\Common\Department;
use App\Product;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PrepickDetail extends Model
{
    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $employeeCreate = auth()->user();
            if(!$model->company_id) {
                $model->company_id = $employeeCreate->info->company_id;
                $model->save();
            }
        });
    }

    public function employee () {
        return $this->belongsTo('App\Employee', 'employee_id','id');
    }

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function customer () {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id','id');
    }

    public function warehousePrepickRequest()
    {
        return $this->belongsTo('App\Model\Warehouse\WarehousePrepickRequest','warehouse_prepick_request_id','id');
    }

    public function objectable()
    {
        return $this->morphTo();
    }

    public static function searchByFilter($request)
    {
        $config = Config::getConfig();
        $now = Carbon::now()->format('Y-m-d');

        $prepick = PrepickDetail::query()->from('prepick_details as pds')
            ->select(['pds.product_id', 'pds.employee_id', 'pds.expire_date', DB::raw('SUM(pds.qty) as prepick_qty')])
            ->where('company_id',Auth::user()->info->company_id)
            ->groupBy('pds.product_id')
            ->having('prepick_qty', '>', 0);

        if ($request->type == 'expiring') {
            $prepick = $prepick->whereRaw('? BETWEEN pds.expire_date AND DATE_ADD(pds.expire_date, INTERVAL ? DAY)', [$now, $config->warning_day])
                ->where('pds.employee_id', Auth::user()->id);

        } else if ($request->type == 'accounting_expiring') {
            $prepick = $prepick->whereRaw('? BETWEEN pds.expire_date AND DATE_ADD(pds.expire_date, INTERVAL ? DAY)', [$now, $config->warning_day]);
        }

        if (!empty($request->company)) {
            $prepick = $prepick->whereIn('employee_id', Company::getMembers($request->company));
        }

        if (!empty($request->department)) {
            $prepick = $prepick->whereIn('employee_id', Department::getMembers($request->department));
        }

        if (!empty($request->employee)) {
            $prepick = $prepick->where('employee_id', $request->employee);
        }

        if (!empty($request->customer_id)) {
            $prepick = $prepick->where('customer_id', $request->customer_id);
        }

        if (!empty($request->status)) {
            if($request->status == 1) {
                $prepick = $prepick->where('expire_date', '>', $now);
            } elseif ($request->status == 2) {
                $prepick = $prepick->where('expire_date', '<', $now);
            } elseif ($request->status == 3) {
                $prepick = $prepick->where('expire_date', '=', $now);
            }
        }

        $acc = AccountingStock::query()->from('accounting_stocks as acs')
        ->with('accounting_warehouse')
        ->leftJoin('accounting_warehouses as acw','acs.accounting_warehouse_id','=','acw.id')
        ->where('acw.company_id', Auth::user()->info->company_id)
        ->whereNotNull('acs.stock_id')
        ->select(['acs.product_id', DB::raw('SUM(acs.qty) as stock_qty')])
        ->groupBy('acs.product_id');

        $products = Product::query()->from('products as p')
        ->select(['p.id', 'p.code as product_code', 'p.name as product_name','b.name as brand', 'pm.name as model', 'prepick.expire_date as expire_date', 'prepick.employee_id as employee_id', 'prepick.prepick_qty as qty', 'acc.stock_qty as total_qty'])
        ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
        ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
        ->JoinSub($prepick, 'prepick', function ($join) {
            $join->on('prepick.product_id', '=', 'p.id');
        })
         ->leftJoinSub($acc, 'acc', function ($join) {
            $join->on('acc.product_id', '=', 'p.id');
        })
        ->with([
            'units' => withUnits(),
        ]);

		if (!empty($request->product_id)) {
            $products = $products->where('p.id', $request->product_id);
        }

        if (!empty($request->name)) {
            $products = $products->where('p.name', 'LIKE', '%'.$request->name.'%');
        }

        if (!empty($request->code)) {
            $products = $products->where('p.code', 'LIKE', '%'.$request->code.'%');
        }

        if (!empty($request->model)) {
            $products = $products->where('p.model_id', $request->model);
        }

        if (!empty($request->brand)) {
            $products = $products->where('p.brand_id', $request->brand);
        }

        return $products;
    }

    public static function searchByFilterEmployee($request)
    {
        $config = Config::getConfig();
        $now = Carbon::now()->format('Y-m-d');

        $prepick = PrepickDetail::query()->from('prepick_details as pds')
            ->select(['pds.product_id', 'pds.employee_id', 'pds.expire_date', DB::raw('SUM(pds.qty) as prepick_qty')])
            ->where('employee_id', Auth::user()->id)
            ->groupBy('pds.product_id', 'pds.employee_id',)
            ->having('prepick_qty', '>', 0);

        $acc = AccountingStock::query()->from('accounting_stocks as acs')
        ->with('accounting_warehouse')
        ->leftJoin('accounting_warehouses as acw','acs.accounting_warehouse_id','=','acw.id')
        ->whereNotNull('acs.stock_id')
        ->select(['acs.product_id', DB::raw('SUM(acs.qty) as stock_qty')])
        ->groupBy('acs.product_id');

        if (!empty($request->company)) {
            $prepick = $prepick->where('company_id', $request->company);
            $acc = $acc->where('acw.company_id', $request->company);
        }

        if (!empty($request->customer_id)) {
            $prepick = $prepick->where('customer_id', $request->customer_id);
        }

        if (!empty($request->status)) {
            if($request->status == 1) {
                $prepick = $prepick->where('expire_date', '>', $now);
            } elseif ($request->status == 2) {
                $prepick = $prepick->where('expire_date', '<', $now);
            } elseif ($request->status == 3) {
                $prepick = $prepick->where('expire_date', '=', $now);
            }
        }

        $products = Product::query()->from('products as p')
        ->select(['p.id', 'p.code as product_code', 'p.name as product_name','b.name as brand', 'pm.name as model', 'prepick.expire_date as expire_date', 'prepick.employee_id as employee_id', 'prepick.prepick_qty as qty', 'acc.stock_qty as total_qty'])
        ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
        ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
        ->JoinSub($prepick, 'prepick', function ($join) {
            $join->on('prepick.product_id', '=', 'p.id');
        })
         ->leftJoinSub($acc, 'acc', function ($join) {
            $join->on('acc.product_id', '=', 'p.id');
        })
        ->with([
            'units' => withUnits(),
        ]);

		if (!empty($request->product_id)) {
            $products = $products->where('p.id', $request->product_id);
        }

        if (!empty($request->name)) {
            $products = $products->where('p.name', 'LIKE', '%'.$request->name.'%');
        }

        if (!empty($request->code)) {
            $products = $products->where('p.code', 'LIKE', '%'.$request->code.'%');
        }

        if (!empty($request->model)) {
            $products = $products->where('p.model_id', $request->model);
        }

        if (!empty($request->brand)) {
            $products = $products->where('p.brand_id', $request->brand);
        }

        return $products;
    }
}

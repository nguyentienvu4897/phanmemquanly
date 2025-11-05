<?php

namespace App\Model\Warehouse;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class BorrowSellRequestProduct extends Model
{

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\BorrowSellRequest', 'parent_id','id');
    }
    public function parent_2 () {
        return $this->belongsTo('App\Model\Warehouse\BorrowSellRequest', 'parent_id','id');
    }
    public function details () {
        return $this->hasMany('App\Model\Warehouse\BorrowSellRequestProductDetail', 'parent_id','id');
    }

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function objectable () {
        return $this->morphTo('objectable');
    }

    public function contract_promotion () {
        return $this->belongsTo('App\Model\Sale\ContractPromotion', 'contract_promotion_id','id');
    }

    public function unit () {
        return $this->belongsTo('App\Model\Product\Unit', 'unit_id','id');
    }

    public function brand () {
        return $this->belongsTo('App\Model\Product\Brand', 'brand_id','id');
    }

    public function model() {
        return $this->belongsTo( 'App\Model\Product\ProductModel', 'model_id', 'id' );
    }

    public static function getReportSummarySale($request, $permissions = [])
    {
        $query = BorrowSellRequestProduct::query()->with(['product.stocks', 'parent'])
            ->select(['id', 'parent_id', 'product_id', 'product_name', 'code', 'created_at',
            DB::raw('SUM((approved_qty - returned_qty) * unit_coefficient) as sum_real_qty'),
            DB::raw('SUM(approved_qty * unit_coefficient) as sum_exported_qty'),
            DB::raw('SUM(returned_qty * unit_coefficient) as sum_returned_qty'),
            DB::raw('SUM(allocated_price * (approved_qty - returned_qty)) as sum_allocated_price'),
            DB::raw('SUM(net_price * (approved_qty - returned_qty)) as sum_net_price'),
            DB::raw('SUM(export_price * (approved_qty - returned_qty)) as sum_export_price'),
        ])
        ->where('approved_qty', '>', 0)
        ->whereHas('parent', function ($sql) {
            $sql->whereIn('status', [1, 12, 13]);
        })
        ->groupBy('product_id');

        $user = auth()->user();

//        if ($user->hasPermissionTo('Xem báo cáo tổng hợp bán hàng của tổng công ty')) {
//        } else if ($user->hasPermissionTo('Xem báo cáo tổng hợp bán hàng của công ty')) {
//            $query->whereHas('parent', function ($sql) use ($user) {
//                $sql->where('company_id', $user->info->company_id);
//            });
//        } else if ($user->hasPermissionTo('Xem báo cáo tổng hợp bán hàng của phòng ban')) {
//            $query->whereHas('parent', function ($sql) use ($user) {
//                $sql->where('department_id', $user->info->department_id);
//            });
//        } else if ($user->hasPermissionTo('Xem báo cáo tổng hợp bán hàng của bộ phận')) {
//            $query->whereHas('parent', function ($sql) use ($user) {
//                $sql->where('part_id', $user->info->part_id);
//            });
//        } else {
//            $query->where('created_by', $user->id);
//        }

        if ($request->employee_id) {
            $query->whereHas('parent', function ($sql) use ($request) {
                $sql->where('created_by', $request->employee_id);
            });
        } else {
            $query->whereHas('parent', function ($sql) use ($request, $user) {
                $sql->where('created_by', $user->id);
            });
        }


        if ($request->date_from) {
            $data_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $query->where('created_at', '>', $data_from);
        }

        if ($request->date_to) {
            $data_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $query->where('created_at', '<', $data_to);
        }

        if ($request->product_name) {
            $query->where('product_name', 'like', "%$request->product_name%");
        }

        if ($request->product_code) {
            $query->where('code', 'like', "%$request->product_code%");
        }

        if ($request->brand_id) {
            $query->whereHas('product', function ($sql) use ($request) {
                $sql->where('brand_id', $request->brand_id);
            });
        }

        if ($request->manufacture_id) {
            $query->whereHas('product', function ($sql) use ($request) {
                $sql->where('manufacture_id', $request->manufacture_id);
            });
        }

        if ($request->group_id) {
            $query->whereHas('product', function ($sql) use ($request) {
                $sql->where('group_id', $request->group_id);
            });
        }

        if ($request->warehouses) {
            $query->whereHas('product', function ($sql) use ($request) {
                $sql->whereHas('stocks', function ($sql) use ($request) {
                    $sql->whereIn('warehouse_id', $request->warehouses);
                });
            });
        }

        if ($request->customer_id) {
            $query->whereHas('parent', function ($sql) use ($request) {
                $sql->where('customer_id', $request->customer_id);
            });
        }

        return $query->get();
    }

    public static function getBorrowSellRequestProducts ($request, $permissions = []) {
        $user = auth()->user();
        $query = BorrowSellRequestProduct::query()->with(['product', 'parent.contractable'])
            ->where('approved_qty', '>', 0)
            ->whereHas('parent', function ($sql) {
                $sql->whereIn('status', [1, 12, 13]);
            });
        if ($request->employee_id) {
            $query->whereHas('parent', function ($sql) use ($request) {
                $sql->where('created_by', $request->employee_id);
            });
        } else {
            $query->whereHas('parent', function ($sql) use ($request, $user) {
                $sql->where('created_by', $user->id);
            });
        }

        if ($request->product_id) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->date_from) {
            $data_from = Carbon::createFromFormat('d/m/Y', $request->date_from)->format('Y-m-d');
            $query->where('created_at', '>', $data_from);
        }

        if ($request->date_to) {
            $data_to = Carbon::createFromFormat('d/m/Y', $request->date_to)->format('Y-m-d');
            $query->where('created_at', '<', $data_to);
        }

        if ($request->customer_id) {
            $query->whereHas('parent', function ($sql) use ($request) {
                $sql->where('customer_id', $request->customer_id);
            });
        }

        return $query->get();
    }
}

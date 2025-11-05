<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class HoldDetailLog extends Model
{
    public static function getDetailLog ($request) {
        $query = HoldDetailLog::query()->from('hold_detail_logs as hlog')
        ->select([
            DB::raw("COALESCE(pirs.code,pers.code) as request_code"),
            DB::raw("COALESCE(pirs.id,pers.id) as request_id"),
            DB::raw("COALESCE(pis.approved_time,pes.approved_time) as date_accounting"),
            DB::raw("COALESCE(pis.code,pes.code) as bill_code"),
            DB::raw("COALESCE(pis.id,pes.id) as bill_id"),
            'hd.warehouse_id',
            'w.code as w_code',
            'w.name as w_name',
            DB::raw("(CASE WHEN hlog.change > 0 THEN hlog.change ELSE 0 END) as hold_qty"),
            DB::raw("(CASE WHEN hlog.change < 0 THEN -hlog.change ELSE 0 END) as export_qty"),
            'hlog.qty_after as qty_after',
            'hlog.objectable_type'
        ])
        ->leftJoin('hold_details as hd', 'hd.id', '=', 'hlog.hold_detail_id')

        ->leftJoin('warehouses as w', 'w.id', '=', 'hd.warehouse_id')
        ->leftJoin('product_import_details as pid', function ($join) {
            $join->on('pid.id', '=', 'hlog.objectable_id')->where('hlog.objectable_type', ProductImportDetail::class);
        })
        ->leftJoin('product_imports as pis', 'pis.id', '=', 'pid.parent_id')
        ->leftJoin('product_import_requests as pirs', 'pirs.id', '=', 'pis.product_import_request_id')

        ->leftJoin('product_export_detail_accounting as peda', function ($join) {
            $join->on('peda.id', '=', 'hlog.objectable_id')->where('hlog.objectable_type', ProductExportDetailAccounting::class);
        })
        ->leftJoin('product_exports as pes', 'pes.id', '=', 'peda.product_export_id')
        ->leftJoin('product_export_requests as pers', 'pers.id', '=', 'pes.product_export_request_id')

        ->leftJoin('employees as e', 'e.id', '=', 'hd.employee_id')
        ->leftJoin('employee_infos as em_info', 'e.employee_info_id', '=', 'em_info.id')
        ->leftJoin('departments as dept', 'em_info.department_id', '=', 'dept.id')

        ->where('hd.customer_id', $request->customer_id)
        ->where('hd.employee_id', $request->employee_id)
        ->where('hd.product_id', $request->product_id);

        if (auth()->user()->can('Xem báo cáo hàng gửi theo tổng công ty')) {

        } else if (auth()->user()->can('Xem báo cáo hàng gửi theo công ty')) {
            $query = $query->where('hd.company_id', auth()->user()->info->company_id);
        } else if (auth()->user()->can('Xem báo cáo hàng gửi theo phòng ban')) {
            $query = $query->where('dept.id', auth()->user()->info->department_id);
        } else {
            $query = $query->where('hd.employee_id', auth()->user()->id);
        }

        if ($request->date_from) {
            $query = $query->where('hlog.created_at', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query = $query->where('hlog.created_at', '<=', $request->date_to);
        }

        if ($request->warehouse_id) {
            $query->where('hd.warehouse_id', $request->warehouse_id);
        }

        if ($request->request_code) {
            $query->where(function ($q) use ($request) {
                $q->where('pers.code', 'like', "%$request->request_code%")->orWhere('pirs.code', 'like', "%$request->request_code%");
            });
        }

        if ($request->bill_code) {
            $query->where(function ($q) use ($request) {
                $q->where('pes.code', 'like', "%$request->bill_code%")->orWhere('pis.code', 'like', "%$request->bill_code%");
            });
        }

        return $query->get();

    }

    public static function summary ($data) {
        $total = ['hold_qty' => 0, 'export_qty' => 0];
        foreach ($data as $item) {
            $total['hold_qty'] += $item->hold_qty;
            $total['export_qty'] += $item->export_qty;
        }
        return $total;
    }
}

<?php

namespace App\Http\Controllers\Accounting;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Auth;
use App\Employee;
use App\Model\Common\Department;
use App\Model\Common\Config;
use Illuminate\Validation\Rule;
use Yajra\DataTables\DataTables;
use Validator;
use DB;
use \stdClass;
use Response;
use \Carbon\Carbon;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseImport;

class AccountingInfosController extends Controller
{
    public function activities() {
        $data = $this->getActivities(Auth::user()->accounting_warehouse_ids);
        return view('accounting.info.activities', compact(['data']));
    }

    public function getActivities($warehouse_ids) {
        $company_id = Auth::user()->company_id ?? 1;

        $export_request = ProductExportRequest::from('product_export_requests as per')
            ->leftJoin('employees as e', 'e.id', '=', 'per.created_by')
            ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e.employee_info_id')
            ->where(function($q) {
                $q->whereIn('per.status', [2, 7])->orWhere(function($q1) {
                    $q1->whereNotIn('per.status', [3, 6])->where('per.received_time', '>=', date('Y-m-d'));
                });
            })
            ->whereIn('per.warehouse_id', $warehouse_ids)
            ->where('ei.company_id', $company_id)
            ->select([
                'per.id', 'per.code', 'per.created_at', 'per.received_time', 'per.approved_time', 'per.handled_time',
                DB::raw('"export_request" as data_type'), 'ei.fullname as requester', DB::raw('"Yêu cầu xuất hàng" as type_name'),
                DB::raw('(CASE WHEN per.handled_time IS NOT NULL THEN 0 ELSE 1 END) as position')
            ]);
        $export = WarehouseExport::from('warehouse_exports as we')
            ->leftJoin('employees as e', 'e.id', '=', 'we.created_by')
            ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e.employee_info_id')
            ->where(function($q) {
                $q->whereIn('we.status', [2, 7])->orWhere(function($q1) {
                    $q1->whereNotIn('we.status', [4, 5, 6])->where('we.received_time', '>=', date('Y-m-d'));
                });
            })
            ->whereIn('we.warehouse_id', $warehouse_ids)
            ->where('ei.company_id', $company_id)
            ->select([
                'we.id', 'we.code', 'we.created_at', 'we.received_time', 'we.approved_time', 'we.handled_time',
                DB::raw('"export" as data_type'), 'ei.fullname as requester', DB::raw('"Xuất kho" as type_name'),
                DB::raw('(CASE WHEN we.handled_time IS NOT NULL THEN 0 ELSE 1 END) as position')
            ]);

        $import_request = ProductImportRequest::from('product_import_requests as pir')
            ->leftJoin('employees as e', 'e.id', '=', 'pir.created_by')
            ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e.employee_info_id')
            ->where(function($q) {
                $q->whereIn('pir.status', [2, 7])->orWhere(function($q1) {
                    $q1->whereNotIn('pir.status', [3, 6])->where('pir.received_time', '>=', date('Y-m-d'));
                });
            })->whereIn('pir.warehouse_id', $warehouse_ids)
            ->where('ei.company_id', $company_id)
            ->select([
                'pir.id', 'pir.code', 'pir.created_at', 'pir.received_time', 'pir.approved_time', 'pir.handled_time',
                DB::raw('"import_request" as data_type'), 'ei.fullname as requester', DB::raw('"Yêu cầu nhập hàng" as type_name'),
                DB::raw('(CASE WHEN pir.handled_time IS NOT NULL THEN 0 ELSE 1 END) as position')
            ]);

        $import = WarehouseImport::from('warehouse_imports as wi')
            ->leftJoin('employees as e', 'e.id', '=', 'wi.created_by')
            ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e.employee_info_id')
            ->where(function($q) {
                $q->whereIn('wi.status', [2, 7])->orWhere(function($q1) {
                    $q1->whereNotIn('wi.status', [4, 5, 6])->where('wi.received_time', '>=', date('Y-m-d'));
                });
            })->whereIn('wi.warehouse_id', $warehouse_ids)
            ->where('ei.company_id', $company_id)
            ->select([
                'wi.id', 'wi.code', 'wi.created_at', 'wi.received_time', 'wi.approved_time', 'wi.handled_time',
                DB::raw('"import" as data_type'), 'ei.fullname as requester', DB::raw('"Nhập kho" as type_name'),
                DB::raw('(CASE WHEN wi.handled_time IS NOT NULL THEN 0 ELSE 1 END) as position')
            ]);

        $data = $export_request
            ->union($import_request)
            ->union($export)
            ->union($import)
            ->orderBy('position', 'DESC')
            ->orderBy('received_time', 'DESC')->get();

        return $data;
    }
}

<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\Model\Common\EmployeeInfo;
use Illuminate\Support\Facades\Log;

class AccountingStockLog extends Model
{
    public CONST NHAP_THUONG = 1;
    public CONST NHAP_TON_DAU = 2;

    public static function boot () {
        parent::boot();
        self::created(function ($model) {
            $model->company_id = auth()->user()->info->company_id;
            $model->save();
        });
    }

    public function accounting_stock() {
        return $this->belongsTo(AccountingStock::class, 'accounting_stock_id', 'id');
    }

    public function objectable () {
        return $this->morphTo('objectable');
    }

    public function getValueDetails($type = "after") {
        $in_stock = $type == "after" ? $this->qty_after : $this->qty_before;
        $imports = [];
        $max = $type == "after" ? $this->id + 1 : $this->id;
        while($in_stock > 0) {

            $log = self::where('id', '<', $max)->with(['objectable'])
                ->where('accounting_stock_id', $this->accounting_stock_id)
                ->where('change', '>', 0)
                ->orderBy('id', 'DESC')
                ->first();

            if (!$log) {
                Log::info($this->id);
                Log::info($type);
                Log::info('---');
            }
            $max = $log->id;

            if ($log->objectable_type == ProductImportDetailAccounting::class) {
                $import_qty = $log->objectable->import_qty;
                $import_price = $log->objectable->product_import_detail->import_price;
            }
            if ($log->objectable_type == BeginningAccountingStock::class) {
                $import_qty = $log->objectable->import_qty;
                $import_price = $log->objectable->import_price;
            }
            if ($log->objectable_type == InventoryImportDetailAccWarehouse::class) {
                $import_qty = $log->objectable->import_qty;
                $import_price = $log->objectable->import_price;
            }
            if ($log->objectable_type == ProductTransferDetail::class) {
                $import_qty = $log->objectable->qty * $log->objectable->unit_coefficient;
                $import_price = $log->objectable->export_price;
            }

            if ($in_stock >= $import_qty) {
                $in_stock -= $import_qty;
                array_push($imports, [
                    'qty' => $import_qty,
                    'import_price' => $import_price
                ]);
            } else {
                array_push($imports, [
                    'qty' => $in_stock,
                    'import_price' => $import_price
                ]);
                $in_stock = 0;
            }
        }
        return $imports;
    }

    public function calculateValue($type = "after") {
        $total = 0;
        foreach($this->getValueDetails($type) as $d) {
            $total += $d['qty'] * $d['import_price'];
        }
        return $total;
    }

    public static function saleReportSearchDetails($request) {
        $result = self::from('accounting_stock_logs as asl')
            ->join('stocks as s', 'asl.stock_id', '=', 's.id')
            ->join('products as p', 'p.id', '=', 's.product_id')
            ->join('product_export_details as ped', 'asl.product_export_detail_id', '=', 'ped.id')
            ->join('product_exports as pe', 'ped.parent_id', '=', 'pe.id')
            ->join('contracts as c', 'pe.contract_id', '=', 'c.id')
            ->join('employees as e', 'c.created_by', '=', 'e.id')
            ->join('employee_infos as ei', 'e.employee_info_id', '=', 'ei.id')
            ->join('customers as cus', 'c.customer_id', '=', 'cus.id')
            ->where('asl.product_export_detail_id', '!=', null)
            ->whereIn('pe.type', [ProductExport::XUAT_HANG_KM, ProductExport::XUAT_HANG_THUONG])
            ->where('p.id', '=', $request->product_id);

        if (!empty($request->filter)) {
            if (isset($request->filter['warehouses'])) {
                $result = $result->whereIn('s.warehouse_id', $request->filter['warehouses']);
            }
        }

        if (!empty($request->from_date)) {
            $result = $result->where('asl.created_at', '>=', $request->from_date);
        }

        if (!empty($request->to_date)) {
            $result = $result->where('asl.created_at', '<', $request->to_date);
        }

        if (!empty($request->customer_id)) {
            $result = $result->where('c.customer_id', $request->customer_id);
        }

        if (!empty($request->company_id)) {
            $employees = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                ->where('company_id', $request->company_id)
                ->select(['e.id'])
                ->pluck('id')
                ->toArray();
            $result = $result->whereIn('c.created_by', $employees);
        }

        if (!empty($request->department_id)) {
            $employees = EmployeeInfo::leftJoin('employees as e', 'e.employee_info_id', '=', 'employee_infos.id')
                ->where('department_id', $request->department_id)
                ->select(['e.id'])
                ->pluck('id')
                ->toArray();
            $result = $result->whereIn('c.created_by', $employees);
        }

        if (!empty($request->employee_id)) {
            $result = $result->where('c.created_by', $request->employee_id);
        }

        if (!empty($request->product_name)) {
            $result = $result->where('p.name', 'LIKE', '%'.$request->product_name.'%');
        }

        if (!empty($request->product_code)) {
            $result = $result->where('p.code', 'LIKE', '%'.$request->product_code.'%');
        }

        if (!empty($request->product_group)) {
            $result = $result->where('p.group_id', $request->product_group);
        }

        $result = $result->select([
            'pe.id as product_export_id', 'pe.code as product_export_code', 'pe.approved_time as product_export_date',
            'c.id as contract_id', 'c.type as contract_type', 'c.code as contract_code', 'cus.fullname as customer_name',
            'ei.fullname as employee_name'
        ])
        ->orderBy('pe.approved_time', 'ASC');

        return $result;
    }
}

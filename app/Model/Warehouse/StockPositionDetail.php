<?php

namespace App\Model\Warehouse;

use App\Model\Common\Company;
use Illuminate\Database\Eloquent\Model;
use DB;

class StockPositionDetail extends Model
{
    public static function boot () {
        parent::boot();
        self::created(function ($model) {
            if (!$model->company_id) {
                $model->company_id = $model->lot->company_id;
                $model->save();
            }
        });
    }

    protected $cast = ['qty' => 'integer'];

    public function position () {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id','id');
    }

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function lot() {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImportLot', 'import_lot_id','id');
    }

    public function company() {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public static function directExportFilter($result, $request) {
        if (!empty($request->filter)) {
            if (isset($request->filter['warehouses'])) {
                $result = $result->whereIn('s.warehouse_id', $request->filter['warehouses']);
            }
        }

        if (!empty($request->product_name)) {
            $result = $result->where('p.name', 'LIKE', '%'.$request->product_name.'%');
        }

        if (!empty($request->product_code)) {
            $result = $result->where('p.code', 'LIKE', '%'.$request->product_code.'%');
        }

        if (!empty($request->model)) {
            $result = $result->where('pm.name', 'LIKE', '%'.$request->model.'%');
        }

        if (!empty($request->brand_id)) {
            $result = $result->where('p.brand_id', $request->brand_id);
        }

        if (!empty($request->manufacture_id)) {
            $result = $result->where('p.manufacture_id', $request->manufacture_id);
        }

        if (!empty($request->group_id)) {
            $result = $result->where('p.group_id', $request->group_id);
        }

        if (!empty($request->requester)) {
            $result = $result->where('pir.created_by', $request->requester);
        }

        if (!empty($request->product_type)) {
            $result = $result->where('p.product_type', $request->product_types);
        }
    }

    public static function directExportSearchData($request) {
        $result = self::from('stock_position_details as spd')
            ->join('warehouse_import_lots as wil', 'spd.import_lot_id', '=', 'wil.id')
            ->join('products as p', 'p.id', '=', 'spd.product_id')
            ->join('stock_positions as sp', 'sp.id', '=', 'spd.stock_position_id')
            ->join('stocks as s', 's.id', '=', 'sp.stock_id')
            ->join('warehouses as w', 'w.id', '=', 's.warehouse_id')
            ->join('product_units as pu', 'pu.product_id', '=', 'p.id')
            ->join('units as u', 'u.id', '=', 'pu.unit_id')
            ->leftJoin('warehouse_imports as wi', 'wil.parent_id', '=', 'wi.id')
            ->leftJoin('warehouse_import_requests as wir', 'wir.id', '=', 'wi.warehouse_import_request_id')
            ->leftJoin('product_import_requests as pir', 'pir.id', '=', 'wir.product_import_request_id')
            ->leftJoin('employees as e', 'e.id', '=', 'pir.created_by')
            ->leftJoin('employee_infos as ei', 'ei.id', '=', 'e.employee_info_id')
            ->leftJoin('departments as d', 'd.id', '=', 'ei.department_id')
            ->leftJoin('brands as b', 'b.id', '=', 'p.brand_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->leftJoin('groups as g', 'g.id', '=', 'p.group_id')
            ->where('pu.is_base', true)
            ->where('w.type', Warehouse::NHAP_XUAT_THANG)
            ->where('spd.qty', '>', 0);

        self::directExportFilter($result, $request);

        $result = $result->select([
            'p.name as product_name', 'p.code as product_code', 'b.name as brand', 'spd.qty', 'u.name as unit_name',
            'pir.code as request_code', 'pm.name as model', 'wil.lot_number', 'wil.created_at as import_date',
            'ei.fullname as requester', 'd.code as department_code', 'pir.id as request_id'
        ])
        ->orderBy('wil.created_at', 'ASC');

        return $result;
    }

    public static function directExportSummary($request) {
        $result = self::from('stock_position_details as spd')
            ->join('warehouse_import_lots as wil', 'spd.import_lot_id', '=', 'wil.id')
            ->join('products as p', 'p.id', '=', 'spd.product_id')
            ->join('stock_positions as sp', 'sp.id', '=', 'spd.stock_position_id')
            ->join('stocks as s', 's.id', '=', 'sp.stock_id')
            ->join('warehouses as w', 'w.id', '=', 's.warehouse_id')
            ->leftJoin('warehouse_imports as wi', 'wil.parent_id', '=', 'wi.id')
            ->leftJoin('warehouse_import_requests as wir', 'wir.id', '=', 'wi.warehouse_import_request_id')
            ->leftJoin('product_import_requests as pir', 'pir.id', '=', 'wir.product_import_request_id')
            ->leftJoin('product_models as pm', 'pm.id', '=', 'p.model_id')
            ->where('w.type', Warehouse::NHAP_XUAT_THANG)
            ->where('spd.qty', '>', 0);

        self::directExportFilter($result, $request);

        $result = $result->select([
            DB::raw('SUM(spd.qty) as total_qty')
        ])->first();

        return $result;
    }
}

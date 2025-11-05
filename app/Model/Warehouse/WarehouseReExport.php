<?php

namespace App\Model\Warehouse;

use App\Helpers\FilterDepartmentHelper;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Auth;
use \Carbon\Carbon;
use App\Model\Warehouse\Position;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use Illuminate\Support\Facades\Log;

class WarehouseReExport extends BaseModel
{
    protected $table = 'warehouse_reexports';

    public static function boot()
    {
        parent::boot();
        self::created(function ($model) {
            $warehouseImport = $model->warehouse_import;
            FilterDepartmentHelper::saveInfo($model, $warehouseImport);
        });
    }

    public function warehouse_import() {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImport', 'warehouse_import_id','id');
    }

    public function products () {
        return $this->hasMany('App\Model\Warehouse\WarehouseReExportLot', 'parent_id','id');
    }

    public static function getDataForShow($id) {
        $object = self::where('id', $id)
            ->with([
                'warehouse_import' => function($q) {
                    $q->with([
                        'employee_create' => withInfo(),
                        'products' => function($q) {
                            $q->with([
                                'details' => function($q1) {
                                    $q1->with(['position']);
                                }
                            ]);
                        },
                        'warehouse' => function($q) {
                            $q->select(['id', 'code', 'name']);
                        },
                    ]);
                },
            ])
            ->firstOrFail();
        $result = $object->toArray();
        return $result;
    }

    public function getPrintDataAttribute() {
        $result = [];

        return $result;
    }

    public function getProductTableAttribute() {

    }

    public function updateWarehouse() {
        foreach($this->products as $lot) {
            $stock = Stock::where('warehouse_id', $this->warehouse_import->warehouse_id)->where('product_id', $lot->product_id)->firstOrFail();

            $stock_log = new StockLog();
            $stock_log->stock_id = $stock->id;
            $stock_log->qty_before = $stock->total_qty;
            $stock_log->change = -$lot->export_qty;
            $stock_log->qty_after = $stock->total_qty - $lot->export_qty;
            $stock_log->objectable_id = $lot->id;
            $stock_log->objectable_type = get_class($lot);
            $stock_log->save();

            $stock->total_qty -= $lot->export_qty;
            $stock->save();

            $stock_of_company = StockOfCompany::query()->where('stock_id', $stock->id)
            ->where('company_id', $stock_log->company_id)
            ->first();

            $stock_of_company->qty -= $lot->export_qty;
            $stock_of_company->save();

            foreach($lot->details as $detail) {
                $stock_position = StockPosition::where('stock_id', $stock->id)
                    ->where('product_id', $lot->product_id)
                    ->where('position_id', $detail->position_id)
                    ->firstOrFail();

                $stock_position_log = new StockPositionLog();
                $stock_position_log->qty_before = abs($stock_position->qty);
                $stock_position_log->change = -$detail->qty * $lot->unit_coefficient;
                $stock_position_log->objectable_id = $detail->id;
                $stock_position_log->objectable_type = get_class($detail);
                $stock_position_log->stock_position_id = $stock_position->id;

                $stock_position->qty -= $detail->qty * $lot->unit_coefficient;
                $stock_position->save();

                $stock_position_log->qty_after = $stock_position->qty;
                $stock_position_log->save();


                $stock_position_detail = StockPositionDetail::where('stock_position_id', $stock_position->id)
                    ->where('product_id', $lot->product_id)
                    ->where('position_id', $detail->position_id)
                    ->where('import_lot_id', $detail->import_lot_id)
                    ->firstOrFail();

                $stock_position_company = StockPositionOfCompany::query()->where('stock_position_id', $stock_position->id)
                    ->where('company_id', $stock_position_detail->company_id)
                    ->first();
                $stock_position_company->qty -= $detail->qty * $lot->unit_coefficient;
                $stock_position_company->save();

                // stock_position_detail_logs
                $lastest_position_detail_log = StockPositionDetailLog::where('type', StockPositionDetailLog::NHAP_THUONG)
                    ->where('stock_position_detail_id', $stock_position_detail->id)
                    ->orderBy('id', 'DESC')
                    ->first();

                $stock_position_detail_qty = $lastest_position_detail_log ? $lastest_position_detail_log->qty_after : $stock_position_detail->qty;
                $stock_position_detail_log = new StockPositionDetailLog();
                $stock_position_detail_log->stock_position_detail_id = $stock_position_detail->id;
                $stock_position_detail_log->product_id = $lot->product_id;
                $stock_position_detail_log->position_id = $detail->position_id ;
                $stock_position_detail_log->import_lot_id = $detail->import_lot_id ;
                $stock_position_detail_log->qty_before = $stock_position_detail_qty;
                $stock_position_detail_log->change = -$detail->qty * $lot->unit_coefficient;
                $stock_position_detail_log->qty_after = $stock_position_detail_qty - ($detail->qty * $lot->unit_coefficient);
                $stock_position_detail_log->objectable_id = $detail->id;
                $stock_position_detail_log->objectable_type = get_class($detail);
                $stock_position_detail_log->type = StockPositionDetailLog::NHAP_THUONG;
                $stock_position_detail_log->timestamps = false;
                $stock_position_detail_log->created_at = Carbon::now();
                $stock_position_detail_log->save();

                $stock_position_detail->qty -= $detail->qty * $lot->unit_coefficient;
                $stock_position_detail->save();
            }
        }
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_create' => withInfo(true),
            'warehouse_import' => function($q) {
                $q->select(['id', 'code', 'created_by', 'status'])
                    ->with([
                        'employee_create' => withInfo(),
                    ]);
            }
        ]);
        if ($request->type == 'all') {
            FilterDepartmentHelper::applyFilterWithCreatedBy($result, $request, false);
        } else {
            $result = $result->where('created_by', Auth::user()->id);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->warehouse_import)) {
            $ids = WarehouseImport::where('code', 'like', '%'.$request->warehouse_import.'%')->pluck('id')->toArray();
            $result = $result->whereIn('warehouse_import_id', $ids);
        }

        if (!empty($request->status)) {
            $result = $result->where('status', $request->status);
        }

        if (!empty($request->product_name)) {
            $ids = WarehouseReExportLot::where('product_name', 'like', '%'.$request->product_name.'%')
                ->orWhere('code', 'like', '%'.$request->product_name.'%')
                ->pluck('parent_id')->toArray();
            $result = $result->whereIn('id', $ids);
        }

        if (empty($request->get('order'))) {
            $result = $result->orderBy('created_at', 'DESC');
        }

        if (!empty($request->startDate)) {
            $result = $result->where('created_at', '>=', $request->startDate);
        }

        if (!empty($request->endDate)) {
            $result = $result->where('created_at', '<=', addDay($request->endDate));
        }

        return $result;
    }

    function generateCode() {
        $this->code = "PXL-".generateCode(5, $this->id);
        $this->save();
    }

    public function canView() {
        if ($this->created_by == Auth::user()->id) return true;
        if (auth()->user()->hasRole('Super Admin')) return true;
        return false;
    }

    public function canReExport() {
        return Auth::user()->id == $this->created_by && $this->status == 2;
    }
}

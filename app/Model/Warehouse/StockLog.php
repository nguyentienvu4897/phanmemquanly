<?php

namespace App\Model\Warehouse;

use App\Model\Warehouse\Inventory\WarehouseInventoryExportDetail;
use App\Model\Warehouse\Inventory\WarehouseInventoryImportDetail;
use Illuminate\Database\Eloquent\Model;

class StockLog extends Model
{
    public CONST NHAP_THUONG = 1;
    public CONST NHAP_TON_DAU = 2;

    public static function boot () {
        parent::boot();
        self::created(function ($model) {
            if (!$model->company_id) {
                if ($model->objectable_type == WarehouseImportLot::class || $model->objectable_type == WarehouseExportLot::class
                || $model->objectable_type == WarehouseReImportLot::class || $model->objectable_type == WarehouseReExportLot::class
                || $model->objectable_type == WarehouseInventoryImportDetail::class ) {
                    $model->company_id = $model->objectable->parent->company_id;
                } else if ($model->objectable_type == WarehouseInventoryExportDetail::class) {
                    $model->company_id = $model->objectable->import_lot->company_id;
                } else if ($model->objectable_type == BeginningStock::class) {
                    $model->company_id = $model->objectable->company_id;
                }  else {
                    $model->company_id = auth()->user()->info->company_id;
                }
                $model->save();
            }
        });
    }

    public function objectable () {
        return $this->morphTo('objectable');
    }

    public function import_lot () {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImportLot', 'warehouse_import_lot_id','id');
    }

    public function export_lot () {
        return $this->belongsTo('App\Model\Warehouse\WarehouseExportLot', 'warehouse_export_lot_id','id');
    }

    public function beginning_stock () {
        return $this->belongsTo('App\Model\Warehouse\BeginningStock', 'beginning_stock_id','id');
    }


}

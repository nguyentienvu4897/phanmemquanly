<?php

namespace App\Model\Warehouse;

use App\Model\Warehouse\Inventory\WarehouseInventoryExportDetail;
use App\Model\Warehouse\Inventory\WarehouseInventoryImportDetail;
use Illuminate\Database\Eloquent\Model;

class StockPositionLog extends Model
{
    public CONST NHAP_THUONG = 1;
    public CONST NHAP_TON_DAU = 2;

    public static function boot () {
        parent::boot();
        self::created(function ($model) {
            if (!$model->company_id) {
                if ($model->objectable_type == BeginningStock::class) {
                    $model->company_id = $model->objectable->company_id;
                } else if ($model->objectable_type == WarehouseExportLotDetail::class) {
                    $model->company_id = $model->objectable->parent->parent->company_id;
                } else if ($model->objectable_type == WarehouseImportLotDetail::class) {
                    $model->company_id = $model->objectable->parent->parent->company_id;
                } else if ($model->objectable_type == PositionTransferDetail::class) {
                    $model->company_id = $model->objectable->import_lot->company_id;
                } else if ($model->objectable_type == WarehouseReExportLotDetail::class) {
                    $model->company_id = $model->objectable->import_lot->company_id;
                } else if ($model->objectable_type == WarehouseReImportLotDetail::class) {
                    $model->company_id = $model->objectable->import_lot->company_id;
                } else if ($model->objectable_type == WarehouseInventoryImportDetail::class) {
                    $model->company_id = $model->objectable->parent->company_id;
                } else if ($model->objectable_type == WarehouseInventoryExportDetail::class) {
                    $model->company_id = $model->objectable->import_lot->company_id;
                } else {
                    $model->company_id = auth()->user()->info->company_id;
                }
                $model->save();
            }
        });
    }

    public function objectable () {
        return $this->morphTo('objectable');
    }

    public function import_lot_detail () {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImportLotDetail', 'warehouse_import_lot_detail_id','id');
    }

    public function export_lot_detail () {
        return $this->belongsTo('App\Model\Warehouse\WarehouseExportLotDetail', 'warehouse_export_lot_detail_id','id');
    }

    public function warehouse_reimport_lot_detail () {
        return $this->belongsTo('App\Model\Warehouse\WarehouseReImportLotDetail', 'warehouse_reimport_lot_detail_id','id');
    }

    public function warehouse_reexport_lot_detail () {
        return $this->belongsTo('App\Model\Warehouse\WarehouseReExportLotDetail', 'warehouse_reexport_lot_detail_id','id');
    }

    public function position_transfer_detail () {
        return $this->belongsTo('App\Model\Warehouse\PositionTransferDetail', 'position_transfer_detail_id','id');
    }

    public function beginning_stock () {
        return $this->belongsTo('App\Model\Warehouse\BeginningStock', 'beginning_stock_id','id');
    }

    public function inventory_export_detail () {
        return $this->belongsTo('App\Model\Warehouse\InventoryExportDetail', 'inventory_export_detail_id','id');
    }

    public function inventory_import_detail () {
        return $this->belongsTo('App\Model\Warehouse\InventoryImportDetail', 'inventory_import_detail_id','id');
    }
}

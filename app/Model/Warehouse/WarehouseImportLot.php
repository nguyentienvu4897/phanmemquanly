<?php

namespace App\Model\Warehouse;

use App\Model\Common\Company;
use Illuminate\Database\Eloquent\Model;

class WarehouseImportLot extends Model
{
    public CONST NHAP_THUONG = 1;
    public CONST NHAP_TON_DAU = 2;
    public CONST NHAP_DIEU_CHINH = 3;

    public static function boot () {
        parent::boot();
        self::created(function ($model) {
            if (!$model->company_id) {
                $model->company_id = $model->parent->company_id;
                $model->save();
            }
        });
    }

    public function details () {
        return $this->hasMany('App\Model\Warehouse\WarehouseImportLotDetail', 'parent_id','id');
    }

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function parent() {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImport', 'parent_id', 'id');
    }

    public function beginning_stock() {
        return $this->belongsTo('App\Model\Warehouse\BeginningStock', 'beginning_stock_id', 'id');
    }

    public function order_import_detail()
    {
        return $this->belongsTo(OrderImportRequestProductDetail::class, 'order_import_detail_id', 'id');
    }

    public function company () {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function stockPositionDetail () {
        return $this->hasMany(StockPositionDetail::class, 'import_lot_id','id');
    }

    public function generateLotNumber() {
        $this->lot_number = $this->company->code."-".date("d/m/Y")."-".$this->parent->id."-".$this->product_id."-".$this->unit_id."-".$this->detail_type."-".$this->id;
        $this->save();
    }

}

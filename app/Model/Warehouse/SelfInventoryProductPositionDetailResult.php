<?php

namespace App\Model\Warehouse;

use App\Model\Product\Unit;
use Illuminate\Database\Eloquent\Model;

class SelfInventoryProductPositionDetailResult extends Model
{
    public CONST XUAT = 1;
    public CONST NHAP = 2;
    public CONST DIEU_CHUYEN_DI = 3;
    public CONST DIEU_CHUYEN_DEN = 4;

    public function unit ()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

    public function self_inventory_product_position_detail () {
        return $this->belongsTo(SelfInventoryProductPositionDetail::class, 'self_inventory_product_position_detail_id', 'id');
    }

    public function self_inventory_product_position () {
        return $this->belongsTo(SelfInventoryProductPosition::class, 'self_inventory_product_position_id', 'id');
    }

    public function self_inventory_product () {
        return $this->belongsTo(SelfInventoryProduct::class, 'self_inventory_product_id', 'id');
    }

    public function self_inventory () {
        return $this->belongsTo(SelfInventory::class, 'self_inventory_id', 'id');
    }

    public function handles () {
        return $this->hasMany(InventoryDetailHandle::class, 'self_inventory_detail_id', 'id');
    }

    public function canExportHandle() {
        return $this->parent->parent->parent->canChangeHandle() && $this->real_qty < $this->qty && $this->handled_qty + $this->handling_qty < $this->qty - $this->real_qty;
    }

    public function canImportHandle() {
        return $this->parent->parent->parent->canChangeHandle() && $this->real_qty > $this->qty && $this->handled_qty + $this->handling_qty < $this->real_qty - $this->qty;
    }

    public function canTransferExportHandle() {
        return $this->parent->parent->parent->canTransferHandle() && $this->real_qty < $this->qty && $this->handled_qty + $this->handling_qty < $this->qty - $this->real_qty;
    }

    public function canTransferImportHandle() {
        return $this->parent->parent->parent->canTransferHandle() && $this->real_qty > $this->qty && $this->handled_qty + $this->handling_qty < $this->real_qty - $this->qty;
    }

    public function getImportPrice() {
        if ($this->lot->type == 1) {
            $product_import_detail = ProductImportDetail::where('lot_id', $this->import_lot_id)->firstOrFail();
            return $product_import_detail->import_price;
        } else if ($this->lot->type == 2) {
            return $this->lot->beginning_stock->import_price;
        }
    }

    public function getHandlingQtyAttribute() {
        if ($this->real_qty < $this->qty) {
            return InventoryExportDetail::from('inventory_export_details as ied')
                ->join('inventory_exports as ie', 'ied.parent_id', '=', 'ie.id')
                ->where('ie.status', '!=', 1)
                ->where('inventory_product_position_detail_id', $this->id)->sum('qty');
        } else if ($this->real_qty > $this->qty) {
            return InventoryImportDetail::from('inventory_import_details as iid')
                ->join('inventory_imports as ii', 'iid.parent_id', '=', 'ii.id')
                ->where('ii.status', '!=', 1)
                ->where('inventory_product_position_detail_id', $this->id)->sum('qty');
        }
    }

    public function getHandlingQty($except) {
        if ($this->real_qty < $this->qty) {
            return InventoryExportDetail::from('inventory_export_details as ied')
                ->join('inventory_exports as ie', 'ied.parent_id', '=', 'ie.id')
                ->where('ie.status', '!=', 1)
                ->where('inventory_product_position_detail_id', $this->id)->where('parent_id', '!=', $except)->sum('qty');
        } else if ($this->real_qty > $this->qty) {
            return InventoryImportDetail::from('inventory_import_details as iid')
                ->join('inventory_imports as ii', 'iid.parent_id', '=', 'ii.id')
                ->where('ii.status', '!=', 1)
                ->where('inventory_product_position_detail_id', $this->id)->where('parent_id', '!=', $except)->sum('qty');
        }
    }
}

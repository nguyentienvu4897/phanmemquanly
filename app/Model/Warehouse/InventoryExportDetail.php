<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class InventoryExportDetail extends Model
{

    public function position () {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id','id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\InventoryExport', 'parent_id', 'id');
    }

    public function self_inventory_result () {
        return $this->belongsTo(SelfInventoryProductPositionDetailResult::class, 'self_inventory_result_id', 'id');
    }

    public function acc_warehouses () {
        return $this->hasMany(InventoryExportDetailAccWarehouse::class, 'parent_id', 'id');
    }

    public function calculateExportPrice () {
        $value_before = 0;
        $value_after = 0;
        foreach ($this->acc_warehouses as $warehouse) {
            $acc_stock = AccountingStock::where('accounting_warehouse_id', $warehouse->accounting_warehouse_id)->where('product_id', $this->product_id)->whereNotNull('stock_id')->first();
            $log = AccountingStockLog::where('accounting_stock_id', $acc_stock->id)
            ->where('objectable_id', $warehouse->id)->where('objectable_type', get_class($warehouse))
            ->firstOrFail();
            if ($warehouse->qty > 0) $acc_export_price = ($log->value_before - $log->value_after) / ($warehouse->qty * $this->unit_coefficient);
            $warehouse->export_price = $acc_export_price ?? 0;
            $warehouse->save();
            $value_before += $log->value_before;
            $value_after += $log->value_after;
        }
        $export_price = 0;
        if ($this->qty > 0)  $export_price = ($value_before - $value_after) / ($this->qty * $this->unit_coefficient);
        $this->export_price = $export_price;
        $this->save();
    }


}

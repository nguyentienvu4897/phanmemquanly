<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class InventoryExportDetailAccWarehouse extends Model
{

    public function inventory_import ()
    {
        return $this->belongsTo(InventoryExport::class, 'inventory_import_id', 'id');
    }

    public function parent ()
    {
        return $this->belongsTo(InventoryExportDetail::class, 'parent_id', 'id');
    }

    public function accounting_warehouse ()
    {
        return $this->belongsTo(AccountingWarehouse::class, 'accounting_warehouse_id','id');
    }
}

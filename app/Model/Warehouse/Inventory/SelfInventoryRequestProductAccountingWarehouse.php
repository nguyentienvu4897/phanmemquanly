<?php

namespace App\Model\Warehouse\Inventory;

use App\Model\Warehouse\AccountingWarehouse;
use Illuminate\Database\Eloquent\Model;

class SelfInventoryRequestProductAccountingWarehouse extends Model
{
    public function accounting_warehouse () {
        return $this->belongsTo(AccountingWarehouse::class, 'accounting_warehouse_id', 'id');
    }
}

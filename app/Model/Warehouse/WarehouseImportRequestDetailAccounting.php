<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class WarehouseImportRequestDetailAccounting extends Model
{

    protected $fillable = ['accounting_warehouse_id', 'warehouse_import_request_detail_id', 'warehouse_import_request_id', 'product_id', 'qty'];

    public function product () {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function accounting_warehouse()
    {
        return $this->belongsTo(AccountingWarehouse::class, 'accounting_warehouse_id', 'id');
    }


}

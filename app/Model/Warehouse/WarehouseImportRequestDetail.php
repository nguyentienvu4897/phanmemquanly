<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class WarehouseImportRequestDetail extends Model
{
    protected $cast = ['qty' => 'integer'];

    public function order_import_detail ()
    {
        return $this->belongsTo(OrderImportRequestProduct::class, 'order_import_detail_id', 'id');
    }

    public function acc_warehouses () {
        return $this->hasMany(WarehouseImportRequestDetailAccounting::class, 'warehouse_import_request_detail_id', 'id');
    }
}

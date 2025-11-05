<?php

namespace App\Model\Warehouse;

use App\Product;
use Illuminate\Database\Eloquent\Model;

class WarehouseExportRequestDetailAccounting extends Model
{
    protected $fillable = ['warehouse_export_request_detail_id', 'warehouse_export_request_id', 'accounting_warehouse_id', 'product_id', 'qty'];

    public function warehouse_export_request_detail () {
        return $this->belongsTo(WarehouseExportRequestDetail::class, 'warehouse_export_request_detail_id','id');
    }

    public function warehouse_export_request () {
        return $this->belongsTo(WarehouseExportRequest::class, 'warehouse_export_request_id', 'id');
    }

    public function product () {
        return $this->belongsTo(Product::class, 'product_id','id');
    }

}

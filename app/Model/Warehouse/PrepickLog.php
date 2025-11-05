<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class PrepickLog extends Model
{
    public function objectable() {
        return $this->morphTo();
    }

    public function warehouse_prepick () {
        return $this->belongsTo('App\Model\Warehouse\WarehousePrepickRequestDetail', 'warehouse_prepick_request_detail_id','id');
    }

    public function product_allocation () {
        return $this->belongsTo('App\Model\Order\ProductAllocationDetail', 'product_allocation_detail_id','id');
    }

    public function product_export () {
        return $this->belongsTo('App\Model\Warehouse\ProductExportDetail', 'product_export_detail_id','id');
    }

    public function prepick_transfer () {
        return $this->belongsTo('App\Model\Warehouse\PrepickTransfer', 'prepick_transfer_id','id');
    }

    public function product_import_detail_customer() {
        return $this->belongsTo(ProductImportDetailCustomer::class, 'product_import_detail_customer_id', 'id');
    }

    public function prepick_detail () {
        return $this->belongsTo('App\Model\Warehouse\PrepickDetail', 'prepick_detail_id','id');
    }
}

<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Model\Sale\DeviceError;
use App\Product;


class WrAssignTaskProduct extends BaseModel
{
    const WARRANTY = 0;
    const REPAIR = 1;

    protected $fillable = [
        'wr_assign_task_id',
        'product_id',
        'product_name',
        'product_no_sale_name',
        'product_code',
        'device_error_id',
        'device_error_name',
        'serial',
        'serial_id',
        'add_serial',
        'supplier_id',
        'type',
        'handle_type',
        'model_id',
        'model_name',
        'unit_id',
        'unit_name',
        'qty',
        'rate_effort',
        'benefit_rate',
        'rate_effort_approve',
        'rate_effort_result',
        'note',
        'is_completed',
        'serial_old'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function services() {
        return $this->hasMany(WrAssignTaskProductService::class, 'wr_assign_task_product_id', 'id');
    }

    public function items() {
        return $this->hasMany(WrAssignTaskProductItem::class, 'wr_assign_task_product_id', 'id');
    }

    public function product_device_errors () {
        return $this->hasMany(WrAssignTaskProductDeviceError::class, 'wr_assign_task_product_id', 'id');
    }
}

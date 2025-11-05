<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Model\Product\Unit;
use App\Product;


class WrAssignTaskMerchandise extends BaseModel
{
    protected $fillable = [
        'wr_assign_task_id',
        'product_name',
        'product_id',
        'product_code',
        'model_id',
        'model_name',
        'unit_id',
        'unit_name',
        'qty',
        'export_warehouse_qty',
        'delivery_staff_qty',
        'delivery_customer_qty',
        'staff_reimport_qty',
        'department_reimport_qty'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

}

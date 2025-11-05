<?php

namespace App\Model\Target\Product;

use App\BaseModel;
use App\Model\Common\Department;
use App\Model\Product\Unit;
use App\Product;

class TargetDevelopProductDetail extends BaseModel
{
    public function product () {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function unit () {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

    public function department () {
        return $this->belongsTo(Department::class, 'department_id', 'id');
    }
}

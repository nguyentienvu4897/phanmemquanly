<?php

namespace App\Model\Product;

use App\BaseModel;

class ProductHistory extends BaseModel
{
    protected $fillable = [
        'column_name', 'old_value', 'new_value', 'action', 'status',
        'product_id', 'created_by', 'updated_by', 'product_name',
        'time', 'product_version_id', 'table_name'
    ];
}

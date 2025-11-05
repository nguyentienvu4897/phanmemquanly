<?php

namespace App\Model\Sale;

use App\BaseModel;

class CustomerHistory extends BaseModel
{
    protected $fillable = ['table_name', 'column_name', 'old_value', 'new_value', 'action', 'customer_id', 'customer_version_id', 'created_by'];
}

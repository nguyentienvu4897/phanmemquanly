<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Helpers\FilterDepartmentHelper;
use App\Model\Sale\Customer;
use App\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WrAssignTaskProductItem extends BaseModel
{

    protected $fillable = [
        'wr_assign_task_product_id',
        'wr_assign_task_id',
        'product_name',
        'product_code',
        'product_id',
        'unit_name',
        'unit_id',
        'model_id',
        'model_name',
        'qty',
        'note',
        'note_import_result',
        'note_approve_result',
        'delivery_customer_qty',
        'is_completed'
    ];
}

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

class WrAssignTaskProductService extends BaseModel
{

    protected $fillable = [
        'wr_assign_task_product_id',
        'wr_assign_task_id',
        'cost_name',
        'cost_id',
        'qty',
        'note',
        'payed_price',
        'approve_price',
        'outsourcing_price',
        'cost_price',
        'sell_price',
        'note_import_result',
        'note_approve_result',
        'is_completed'
    ];
}

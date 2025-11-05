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

class WrAssignTaskAssemble extends BaseModel
{
    protected $fillable = [
        'wr_assign_task_id',
        'product_id',
        'product_name',
        'product_code',
        'model_id',
        'model_name',
        'unit_id',
        'unit_name',
        'qty',
        'rate_effort',
        'benefit_rate',
        'rate_effort_approve',
        'rate_effort_result',
        'serial',
        'exportable_id',
        'exportable_code',
        'exportable_type',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function wr_assign_task()
    {
        return $this->belongsTo(WrAssignTask::class, 'wr_assign_task_id', 'id');
    }

}

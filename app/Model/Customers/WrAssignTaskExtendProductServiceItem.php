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

class WrAssignTaskExtendProductServiceItem extends BaseModel
{

    protected $fillable = [
        'wr_assign_task_extend_product_service_id',
        'wr_assign_task_extend_product_id',
        'wr_assign_task_id',
        'product_id',
        'product_name',
        'unit_id',
        'unit_name',
        'model_id',
        'model_name',
        'qty',
        'rate_effort',
        'note',
        'delivery_customer_qty',
        'is_completed'
    ];

    public function product () {
        return $this->belongsTo(Product::class);
    }
}

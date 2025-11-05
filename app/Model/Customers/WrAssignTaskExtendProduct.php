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

class WrAssignTaskExtendProduct extends BaseModel
{

    protected $fillable = [
        'wr_assign_task_id',
        'product_name',
        'product_id',
        'model_id',
        'model_name',
        'serial',
        'type',
        'serial_old',
        'serial_id',
        'add_serial'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function services () {
        return $this->hasMany(WrAssignTaskExtendProductService::class, 'wr_assign_task_extend_product_id', 'id');
    }

}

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

class WrAssignTaskExtendProductService extends BaseModel
{

    protected $fillable = [
        'wr_assign_task_extend_product_id',
        'wr_assign_task_id',
        'level_id',
        'level_name',
        'service_id',
        'service_name',
        'qty',
        'rate_effort',
        'benefit_coefficient',
        'rate_effort_approve',
        'rate_effort_result',
        'note',
        'note_import_result',
        'note_approve_result',
        'is_completed',
        'attachment',
        'available_qty'
    ];

    public function products () {
        return $this->hasMany(WrAssignTaskExtendProductServiceItem::class, 'wr_assign_task_extend_product_service_id', 'id');
    }
}

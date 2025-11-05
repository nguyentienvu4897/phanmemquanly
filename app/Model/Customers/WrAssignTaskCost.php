<?php

namespace App\Model\Customers;

use App\BaseModel;


class WrAssignTaskCost extends BaseModel
{

    protected $fillable = [
        'wr_assign_task_id',
        'cost_id',
        'cost_name',
        'total_price',
        'real_price',
        'suggest_price',
        'approve_price',
        'note_approve_result',
        'note_import_result'
    ];
}

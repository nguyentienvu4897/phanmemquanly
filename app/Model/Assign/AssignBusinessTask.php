<?php

namespace App\Model\Assign;

use App\Helpers\CmcS3Helper;
use App\Model\Accounting\AccountDetail;
use App\Model\Common\Company;
use App\Model\Customers\WrAssignTask;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;


class AssignBusinessTask extends BaseModel
{
    protected $table = 'assign_business_tasks';

    public function wr_assign_task() {
        return $this->belongsTo(WrAssignTask::class, 'wr_assign_task_id');
    }


}

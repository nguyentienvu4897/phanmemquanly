<?php

namespace App\Model\Assign;

use App\BaseModel;


class JobRequest extends BaseModel
{
    protected $table = 'job_requests';

    public function employees() {
        return $this->hasMany(JobRequestEmployee::class,'job_request_id');
    }

    public function details() {
        return $this->hasMany(JobRequestDetail::class,'job_request_id');
    }
}

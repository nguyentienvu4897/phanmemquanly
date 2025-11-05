<?php

namespace App\Model\Assign;

use App\BaseModel;


class AssignBusinessJobRequest extends BaseModel
{
    public function details() {
        return $this->hasMany(AssignBusinessJobRequestDetail::class,'assign_business_job_request_id');
    }

    public function jobRequest() {
        return $this->belongsTo(JobRequest::class,'job_request_id');
    }

    public function syncDetail($details) {
        foreach ($details as $detail) {
            $d = new AssignBusinessJobRequestDetail();
            $d->assign_business_job_request_id = $this->id;
            $d->name = $detail['name'];
            $d->sum_amount_rate_effort = $detail['sum_amount_rate_effort'];
            $d->sum_amount_rate_effort_suggest = $detail['sum_amount_rate_effort_suggest'];
            $d->sum_amount_rate_effort_approve = $detail['sum_amount_rate_effort_approve'];
            $d->status_result = $detail['status_result'];
            $d->approve_note = $detail['approve_note'];
            $d->word_stand = $detail['word_stand'];

            $d->save();
        }
    }
}

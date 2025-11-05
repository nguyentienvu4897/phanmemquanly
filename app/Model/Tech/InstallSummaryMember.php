<?php

namespace App\Model\Tech;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Employee;
use Auth;

class InstallSummaryMember extends Model
{
    public function employee() {
        return $this->belongsTo('App\Employee', 'employee_id', 'id');
    }

    public function dates() {
        return $this->hasMany(InstallSummaryMemberDate::class, 'parent_id', 'id');
    }

    public function syncDates($items) {
        if ($items) {
            foreach ($items as $i) {
                $item = new InstallSummaryMemberDate();
                $item->parent_id = $this->id;
                $item->install_summary_id = $this->parent_id;
                $item->day = $i['day'];
                $item->value = setDefault($i, 'value', "");
                $item->work_day = setDefault($i, 'work_day', 0);
                $item->save();
            }
        }
    }
}

<?php

namespace App\Model\Common;

use App\BaseModel;

class EmployeeHistoryStatus extends BaseModel
{
    protected $table = 'employee_history_statuses';

    public static function saveHistoryStatusEmployee($fieldOriginal, $fieldChange, $employee_info) {
        if(@$fieldChange['leave_date'] || @$fieldChange['return_date']) {
            $employee_history_status = new EmployeeHistoryStatus();
            $employee_history_status->employee_info_id = $employee_info->id;
            $employee_history_status->leave_date = $fieldChange['leave_date'] ?? $fieldOriginal['leave_date'];

            // trường hợp chọn đã nghỉ, không lưu return_date
            if($employee_info->status == 0) {
                $return_date = null;
            } else {
                $return_date = $fieldChange['return_date'] ?? $fieldOriginal['return_date'];
            }

            $employee_history_status->return_date = $return_date;
            $employee_history_status->created_by = auth()->id();
            $employee_history_status->updated_by = auth()->id();
            $employee_history_status->status = $employee_info->status;

            $employee_history_status->save();
        }

    }
}

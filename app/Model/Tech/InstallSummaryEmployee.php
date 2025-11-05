<?php

namespace App\Model\Tech;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Employee;
use Auth;
use App\Model\Common\Road;

class InstallSummaryEmployee extends Model
{
    public function employee() {
        return $this->belongsTo('App\Employee', 'employee_id', 'id');
    }

    public function roads() {
        return $this->hasMany(InstallSummaryEmployeeRoad::class, 'parent_id', 'id');
    }

    public function syncRoads($items) {
        if ($items) {
            foreach ($items as $i) {
                $item = new InstallSummaryEmployeeRoad();
                $item->parent_id = $this->id;
                $item->install_summary_id = $this->parent_id;
                $item->manual_input = setDefault($i, 'manual_input') == 'true';
                $item->road_id = setDefault($i, 'road_id');
                if ($item->manual_input) $item->road_name = setDefault($i, 'road_name');
                else {
                    $item->road_name = $item->road->name;
                }
                $item->transport_type_id = $i['transport_type_id'];
                $item->hour = setDefault($i, 'hour');
                $item->start_time = setDefault($i, 'start_time');
                $item->end_time = setDefault($i, 'end_time');
                $item->has_ticket = setDefault($i, 'has_ticket') == 'true';
                $item->ticket_price = setDefault($i, 'ticket_price');
                $item->real_price = $i['real_price'];
                $item->note = setDefault($i, 'note');
                $item->has_back = setDefault($i, 'has_back') == 'true';
                $item->save();
            }
        }
    }

    public function syncDates($items) {
        if ($items) {
            foreach ($items as $i) {
                $item = new InstallSummaryEmployeeDate();
                $item->parent_id = $this->id;
                $item->install_summary_id = $this->parent_id;
                $item->day = $i['day'];
                $item->value = setDefault($i, 'value');
                $item->work_day = setDefault($i, 'work_day', 0);
                $item->save();
            }
        }
    }
}

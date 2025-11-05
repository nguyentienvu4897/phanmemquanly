<?php

namespace App\Model\Tech;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Employee;
use App\Model\Common\Road;
use App\Model\Common\TransportType;
use Auth;
use DB;
use \Carbon\Carbon;

class InstallSummaryEmployeeRoad extends Model
{
    public function road() {
        return $this->belongsTo(Road::class, 'road_id', 'id');
    }

    public function transport_type() {
        return $this->belongsTo(TransportType::class, 'transport_type_id', 'id');
    }
}

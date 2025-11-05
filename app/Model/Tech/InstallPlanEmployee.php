<?php

namespace App\Model\Tech;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Employee;
use App\Model\Warehouse\ProductExportRequest;
use Auth;
use DB;
use \Carbon\Carbon;
use File;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\CustomClasses\Report;

class InstallPlanEmployee extends Model
{
    public function employee() {
        return $this->belongsTo('App\Employee', 'employee_id','id');
    }
}

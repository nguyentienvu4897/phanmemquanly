<?php

namespace App\Model\Tech;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Employee;
use Auth;
use DB;
use \Carbon\Carbon;
use File;
use Illuminate\Support\Facades\Redis;
use App\Model\Common\Notification;
use App\Model\Common\ReportTemplate;
use App\Model\Product\Group;
use App\CustomClasses\Report;
use App\Model\Common\Version;
use App\Model\Common\History;
use App\Http\Traits\HistoryTrait;

class JobNorm extends BaseModel
{
    use HistoryTrait;
    protected $ignoreProperties = ['id', 'created_by', 'updated_by', 'created_at', 'updated_at', 'product_id'];

    public function versions() {
        return $this->morphMany(Version::class, 'model');
    }

    public function product() {
        return $this->belongsTo('App\Product', 'product_id','id');
    }

    public function job_type() {
        return $this->belongsTo('App\Model\Tech\JobType', 'job_type_id','id');
    }

    public static function getDataForVersion($id) {
        return self::findOrFail($id)
            ->with([
                'product' => function($q) {
                    $q->select(['id', 'code', 'name']);
                },
                'job_type' => function($q) {
                    $q->select(['id', 'name']);
                },
            ]);
    }

    public function createHistoryRecord($version_id, $column_name, $old_value, $new_value) {
        switch ($column_name) {
            case "job_type_id":
                if ($old_value) $old_value = JobType::findOrFail($old_value)->name;
                if ($new_value) $new_value = JobType::findOrFail($new_value)->name;
                break;
        }
        $history = new History();
        $history->version_id = $version_id;
        $history->column_name = $column_name;
        $history->old_value = $old_value;
        $history->new_value = $new_value;
        $history->model_id = $this->id;
        $history->model_type = self::class;
        $history->save();
    }
}

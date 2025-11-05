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

class JobType extends BaseModel
{
    use HistoryTrait;

    protected $ignoreProperties = ['id', 'created_by', 'updated_by', 'created_at', 'updated_at'];

    public function versions()
    {
        return $this->morphMany(Version::class, 'model');
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_update' => withInfo(),
        ]);

        if (!empty($request->created_by)) {
            $result = $result->where('updated_by', $request->created_by);
        }

        if (!empty($request->name)) {
            $result = $result->where('name', 'like', '%'.$request->code.'%');
        }

        if (empty($request->order)) {
            $result = $result->orderBy('id', 'DESC');
        }

        return $result;
    }

    public function canDelete() {
        return !JobNorm::where('job_type_id', $this->id)->first();
    }

    public static function getForSelect() {
        return self::select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public static function getDataForVersion($id) {
        return self::findOrFail($id);
    }

    public function createHistoryRecord($version_id, $column_name, $old_value, $new_value) {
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

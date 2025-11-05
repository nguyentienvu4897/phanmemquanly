<?php

namespace App\Model\Common;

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
use App\Model\Product\ProductTechAttachment;
use App\Model\Product\Group;
use App\CustomClasses\Report;

class AttachmentType extends BaseModel
{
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
        if (ProductTechAttachment::where('attachment_type_id', $this->id)->first()) return false;
        return true;
    }

    public static function getForSelect() {
        return self::select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }
}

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

class Checksheet extends BaseModel
{
    public function details() {
        return $this->hasMany('App\Model\Tech\ChecksheetDetail', 'parent_id', 'id');
    }

    public function groups() {
        return $this->hasMany('App\Model\Product\Group', 'checksheet_id', 'id');
    }

    public static function getDataForEdit($id) {
        return self::where('id', $id)
            ->with([
                'groups' => function($q) {
                    $q->select(['id', 'checksheet_id']);
                },
                'details' => function($q) {
                    $q->with([
                        'items'
                    ]);
                }
            ])
            ->first();
    }

    public static function getDataForShow($id) {
        return self::where('id', $id)
            ->with([
                'groups' => function($q) {
                    $q->select(['id', 'checksheet_id']);
                },
                'details' => function($q) {
                    $q->with([
                        'items'
                    ]);
                }
            ])
            ->first();
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'employee_update' => withInfo(),
            'groups' => function($q) {
                $q->select(['id', 'name', 'checksheet_id']);
            }
        ]);

        if (!empty($request->created_by)) {
            $result = $result->where('updated_by', $request->created_by);
        }

        if (!empty($request->code)) {
            $result = $result->where('code', 'like', '%'.$request->code.'%');
        }

        if (!empty($request->group)) {
            $group = Group::find($request->group);
            $result = $result->where('id', $group->checksheet_id);
        }

        if (empty($request->order)) {
            $result = $result->orderBy('id', 'DESC');
        }

        return $result;
    }

    public function syncDetails($details) {
        ChecksheetDetailItem::where('checksheet_id', $this->id)->delete();
        ChecksheetDetail::where('parent_id', $this->id)->delete();
        foreach($details as $detail) {
            $d = new ChecksheetDetail();
            $d->parent_id = $this->id;
            $d->content = $detail['content'];
            $d->save();
            $d->syncItems($detail['items']);
        }
    }

    public function syncGroups($groups) {
        Group::where('checksheet_id', $this->id)->update([
            'checksheet_id' => null
        ]);
        foreach($groups as $g) {
            $group = Group::find($g);
            $group->checksheet_id = $this->id;
            $group->save();
        }
    }

    function generateCode() {
        $this->code = "CS-".generateCode(5, $this->id);
        $this->save();
    }
}

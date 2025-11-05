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
use App\Model\Common\Company;

class MovingNorm extends BaseModel
{
    public function roads() {
        return $this->hasMany(MovingNormRoad::class, 'parent_id', 'id');
    }

    public function company() {
        return $this->belongsTo(Company::class, 'company_id','id');
    }

    public static function getDataForEdit($id) {
        return self::where('id', $id)
            ->with([
                'roads' => function($q) {
                    $q->with([
                        'transport_types'
                    ]);
                },
            ])
            ->first();
    }

    public static function searchByFilter($request) {
        $result = self::with([
            'company' => function($q) {
                $q->select(['id', 'name']);
            },
            'employee_update' => withInfo(),
        ]);

        if (!empty($request->updated_by)) {
            $result = $result->where('updated_by', $request->updated_by);
        }

        if (!empty($request->company_id)) {
            $result = $result->where('company_id', $request->company_id);
        }

        if (empty($request->order)) {
            $result = $result->orderBy('id', 'DESC');
        }

        return $result;
    }

    public function syncRoads($roads) {
        MovingNormRoadType::where('moving_norm_id', $this->id)->delete();
        MovingNormRoad::where('parent_id', $this->id)->delete();
        if (!$roads) return;
        foreach($roads as $road) {
            $r = new MovingNormRoad();
            $r->parent_id = $this->id;
            $r->road_id = $road['road_id'];
            $r->km = $road['km'];
            $r->save();

            $r->syncTransportTypes($road['transport_types']);
        }
    }

    public static function getDetail($id, $road_id, $transport_type_id) {
        $road = MovingNormRoad::where('parent_id', $id)->where('road_id', $road_id)->first();
        if (!$road) return [];
        $type = MovingNormRoadType::where('parent_id', $road->id)->where('transport_type_id', $transport_type_id)->first();
        return [
            'km' => $road->km,
            'hour' => $type ? $type->hour : null,
            'ticket_price' => $type ? $type->ticket_price : null,
        ];
    }
}

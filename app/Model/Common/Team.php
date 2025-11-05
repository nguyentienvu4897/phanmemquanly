<?php

namespace App\Model\Common;

use App\BaseModel;
use Auth;

class Team extends BaseModel
{
    public static function boot() {
        parent::boot();

        self::saved(function($model){
            $employees = EmployeeInfo::where('part_id', $model->id)
                ->update([
                    'company_id' => $model->part->department->company->id,
                    'department_id' => $model->part->department->id,
                    'part_id' => $model->part_id,
                ]);
        });
    }

    public function part() {
        return $this->belongsTo('App\Model\Common\Part','part_id','id');
    }

    public static function searchByFilter($filter) {
        $teams = Team::select([
            'id',
            'name',
            'telephone',
            'part_id',
            'status',
            'description'
        ])->with([
            'part' => function($q) {
                $q->with([
                    'department' => function($q1) {
                        $q1->with([
                            'company' => function($q2) {
                                $q2->select(['id', 'name']);
                            }
                        ])->select(['id', 'name', 'company_id']);
                    }
                ])->select(['id', 'name', 'department_id']);
            }
        ]);

        $logged_user = Auth::user();
        if (!$logged_user->isRole('Tổng giám đốc')) {
            $part_ids = Part::query()
                ->select('parts.id')
                ->join('departments', 'departments.id', '=', 'parts.department_id')
                ->where('company_id', $logged_user->info->company_id)
                ->pluck('parts.id')
                ->toArray();
            $teams->whereIn('part_id', $part_ids);
        }

        if (!empty($filter->name)) {
            $teams = $teams->where('name', 'like', '%'.$filter->name.'%');
        }

        if ($filter->status === 0 || $filter->status === '0' || !empty($filter->status)) {
            $teams = $teams->where('status', $filter->status);
        }

        if (empty($filter->get('order'))) {
            $teams = $teams->orderBy('created_at', 'DESC');
        }

        return $teams;
    }
}

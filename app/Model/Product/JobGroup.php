<?php

namespace App\Model\Product;
use App\BaseModel;
use App\Model\Product\Chapter;
use App\Model\Product\ProductGroupClassify;
use App\Model\Product\JobCluster;
use App\Model\Product\Group;

class JobGroup extends BaseModel
{
    public static function boot() {
        parent::boot();

        self::saved(function($model){
            ProductGroupClassify::where('chapter_id', $model->id)
                ->update([
                    'scope_id' => $model->chapter->scope_id,
                    'chapter_id' => $model->chapter_id,
                ]);
        });
    }

    public function canDelete() {
        $count = JobCluster::where('group_id', $this->id)->count();
        if ($count > 0) return false;
        $group_count = Group::where('job_group_id', $this->id)->count();
        if ($group_count > 0) return false;
        return true;
    }

    public function job_clusters() {
        return $this->hasMany('App\Model\Product\JobCluster', 'group_id', 'id');
    }

    public function chapter() {
        return $this->belongsTo( 'App\Model\Product\Chapter', 'chapter_id', 'id' );
    }

    public static function searchByFilter($request) {
        $job_groups = JobGroup::select([
            'id',
            'created_at',
            'name',
            'created_by',
            'updated_by',
            'updated_at',
            'status',
            'chapter_id'
        ])->with([
            'employee_create' => withInfo(),
            'employee_update' => withInfo(),
            'chapter' => function($query) {
                $query->select(['id', 'name', 'scope_id'])
                    ->with([
                        'scope' => function($q) {
                            $q->select(['id', 'name']);
                        }
                    ]);
            },
        ])->where('status', '!=', 0);

        if (!empty($request->name)) {
            $job_groups = $job_groups->where('name', 'like', '%'.$request->name.'%');
        }

        if (!empty($request->scope)) {
            $chapters = Chapter::where('scope_id', $request->scope)->pluck('id')->toArray();
            $job_groups = $job_groups->whereIn('chapter_id', $chapters);
        }

        if (!empty($request->chapter)) {
            $job_groups = $job_groups->where('chapter_id', '=', $request->chapter);
        }

        // Order
        if (empty($request->get('order'))) {
            $job_groups = $job_groups->orderBy('created_at', 'DESC');
        }

        return $job_groups;
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name', 'chapter_id'])
            ->orderBy('name', 'ASC')
            ->get();
    }
}

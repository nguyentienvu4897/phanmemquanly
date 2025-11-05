<?php

namespace App\Model\Product;
use App\BaseModel;
use App\Model\Product\Chapter;
use App\Model\Product\JobGroup;
use App\Model\Product\ProductGroupClassify;
use App\Model\Product\Group;

class JobCluster extends BaseModel
{
    public static function boot() {
        parent::boot();

        self::saved(function($model){
            ProductGroupClassify::where('chapter_id', $model->id)
                ->update([
                    'scope_id' => $model->group->chapter->scope_id,
                    'chapter_id' => $model->group->chapter_id,
                    'job_group_id' => $model->group_id,
                ]);
        });
    }

    public function canDelete() {
        $group_count = Group::where('job_cluster_id', $this->id)->count();
        if ($group_count > 0) return false;
        return true;
    }

    public function group() {
        return $this->belongsTo( 'App\Model\Product\JobGroup', 'group_id', 'id' );
    }

    public static function searchByFilter($request) {
        $job_clusters = JobCluster::select([
            'id',
            'created_at',
            'name',
            'created_by',
            'updated_by',
            'updated_at',
            'status',
            'group_id'
        ])->with([
            'employee_create' => withInfo(),
            'employee_update' => withInfo(),
            'group' => function($query) {
                $query->select(['id', 'name', 'chapter_id'])
                    ->with([
                        'chapter' => function($q) {
                            $q->select(['id', 'name', 'scope_id'])
                                ->with([
                                    'scope' => function($q1) {
                                        $q1->select(['id', 'name']);
                                    }
                                ]);
                        }
                    ]);
            },
        ])->where('status', '!=', 0);

        if (!empty($request->name)) {
            $job_clusters = $job_clusters->where('name', 'like', '%'.$request->name.'%');
        }

        if (!empty($request->scope)) {
            $chapters = Chapter::where('scope_id', $request->scope)->pluck('id')->toArray();
            $groups = JobGroup::whereIn('chapter_id', $chapters)->pluck('id')->toArray();
            $job_clusters = $job_clusters->whereIn('group_id', $groups);
        }

        if (!empty($request->chapter)) {
            $groups = JobGroup::where('chapter_id', $request->chapter)->pluck('id')->toArray();
            $job_clusters = $job_clusters->whereIn('group_id', $groups);
        }

        if (!empty($request->group)) {
            $job_clusters = $job_clusters->where('group_id', '=', $request->group);
        }

        // Order
        if (empty($request->get('order'))) {
            $job_clusters = $job_clusters->orderBy('created_at', 'DESC');
        }

        return $job_clusters;
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name', 'group_id'])
            ->orderBy('name', 'ASC')
            ->get();
    }
}

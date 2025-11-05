<?php

namespace App\Model\Product;
use App\BaseModel;
use App\Model\Product\ProductGroupClassify;
use App\Model\Product\JobGroup;
use App\Model\Product\Group;

class Chapter extends BaseModel
{
    public static function boot() {
        parent::boot();

        self::saved(function($model){
            ProductGroupClassify::where('chapter_id', $model->id)
                ->update([
                    'scope_id' => $model->scope_id,
                ]);
        });
    }

    public function canDelete() {
        $count = JobGroup::where('chapter_id', $this->id)->count();
        if ($count > 0) return false;
        $group_count = Group::where('chapter_id', $this->id)->count();
        if ($group_count > 0) return false;
        return true;
    }

    public function job_groups() {
        return $this->hasMany('App\Model\Product\JobGroup', 'chapter_id', 'id');
    }

    public function scope() {
        return $this->belongsTo( 'App\Model\Product\Scope', 'scope_id', 'id' );
    }

    public static function searchByFilter($request) {
        $chapters = Chapter::select([
            'id',
            'created_at',
            'name',
            'created_by',
            'updated_by',
            'updated_at',
            'status',
            'scope_id'
        ])->with([
            'employee_create'=> function($query) {
                $query->select(['id', 'employee_info_id'])
                    ->with([
                        'info' => function($q) {
                            $q->select(['id', 'fullname']);
                        }
                    ]);
            },
            'employee_update'=> function($query) {
                $query->select(['id', 'employee_info_id'])
                    ->with([
                        'info' => function($q) {
                            $q->select(['id', 'fullname']);
                        }
                    ]);
            },
            'scope'
        ])->where('status', '!=', 0);

        if (!empty($request->name)) {
            $chapters = $chapters->where('name', 'like', '%'.$request->name.'%');
        }

        if (!empty($request->scope)) {
            $chapters = $chapters->where('scope_id', '=', $request->scope);
        }

        // Order
        if (empty($request->get('order'))) {
            $chapters = $chapters->orderBy('created_at', 'DESC');
        }

        return $chapters;
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name', 'scope_id'])
            ->orderBy('name', 'ASC')
            ->get();
    }
}

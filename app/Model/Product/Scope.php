<?php

namespace App\Model\Product;
use App\BaseModel;
use App\Model\Product\Chapter;
use App\Model\Product\Group;

class Scope extends BaseModel
{
    public function canDelete() {
        $count = Chapter::where('scope_id', $this->id)->count();
        if ($count > 0) return false;
        $group_count = Group::where('scope_id', $this->id)->count();
        if ($group_count > 0) return false;
        return true;
    }

    public function chapters() {
        return $this->hasMany('App\Model\Product\Chapter', 'scope_id', 'id');
    }

    public static function searchByFilter($request) {
        $scopes = Scope::select([
            'id',
            'created_at',
            'name',
            'created_by',
            'updated_by',
            'updated_at',
            'status',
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
            }
        ])->where('status', '!=', 0);

        if (!empty($request->name)) {
            $scopes = $scopes->where('name', 'like', '%'.$request->name.'%');
        }

        // Order
        if (empty($request->get('order'))) {
            $scopes = $scopes->orderBy('created_at', 'DESC');
        }

        return $scopes;
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }
}

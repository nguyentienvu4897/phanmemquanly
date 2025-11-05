<?php

namespace App\Model\Common;

use Illuminate\Database\Eloquent\Model;

class DepartmentGroup extends Model
{

    public function department()
    {
        return $this->hasMany('App\Model\Common\Department', 'group_id');
    }

    public static function getListData() {
        return self::with([
            'department' => function($q) {
                $q->select(['*', 'id as department_id'])
                    ->where('status', 1);
            },
        ])
         ->where('company_id', auth()->user()->info->company_id)
        ->select(['*', 'id as department_group_id'])
        ->get();
    }
}

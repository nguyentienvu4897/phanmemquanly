<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;

class Attribute extends BaseModel
{

    protected $fillable = [
        'name', 'attribute_code', 'is_filter', 'status', 'created_by', 'updated_by'
    ];

    public function groups() {
        return $this->belongsToMany('App\Model\Product\Group', 'App\Model\Product\AttributeGroup', 'attribute_id', 'group_id');
    }

    public function hasGroup($groupId) {
        foreach ($this->groups as $group) {
            if ($group->id == $groupId) return true;
        }
        return false;
    }

    public static function searchByfilter($filter) {
        $attributes = Attribute::select([
			'id',
            'name',
			'status',
            'updated_at',
            'created_at',
            'created_by',
            'updated_by'
        ])->with(['employee_create', 'employee_update', 'groups']);

        if (!empty($filter->group)) {
            $group = $filter->group;
            $attributes = $attributes->whereHas('groups', function($q) use ($group) {
                $q->where('groups.id', $group);
            });
        }

        if (!empty($filter->name)) {
            $attributes = $attributes->where('name', 'like', '%'.$filter->name.'%');
        }

        if ($filter->status === 0 || $filter->status === '0' || !empty($filter->status)) {
            $attributes = $attributes->where('status', $filter->status);
        }

        if (empty($filter->get('order'))) {
            $attributes = $attributes->orderBy('created_at', 'DESC');
        }

        return $attributes;
    }
}

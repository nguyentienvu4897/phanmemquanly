<?php

namespace App\Model\ProductInfo;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PIAttribute extends BaseModel
{
    protected $table = 'pi_attributes';

    protected $fillable = [
        'name', 'attribute_code', 'is_filter', 'status', 'created_by', 'updated_by'
    ];

    public function groups() {
        return $this->belongsToMany(PIGroup::class, PIAttributeGroup::class, 'attribute_id', 'group_id');
    }

    public function hasGroup($groupId) {
        foreach ($this->groups as $group) {
            if ($group->id == $groupId) return true;
        }
        return false;
    }

    public function canDelete()
    {
        $groups = $this->groups;
        foreach ($groups as $group) {
            if(! $group->canDelete()) return false;
        }

        return true;
    }

    public static function searchByfilter($filter) {
        $attributes = self::select([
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

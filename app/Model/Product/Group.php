<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Product;
use App\Model\Product\TmpProduct;
use App\Model\Product\AttributeGroup;
use App\Model\Tech\Checksheet;

class Group extends BaseModel
{
    public function group_attributes() {
        return $this->belongsToMany('App\Model\Product\Attribute', 'App\Model\Product\AttributeGroup', 'group_id', 'attribute_id');
    }

    public function checksheet() {
        return $this->belongsTo(Checksheet::class, 'checksheet_id', 'id' );
    }

    public function products() {
        return $this->hasMany(Product::class,'group_id');
    }

    public function hasAttribute($attributeId) {
        foreach ($this->group_attributes as $attr) {
            if ($attr->id == $attributeId) return true;
        }
        return false;
    }

    public function canDelete() {
        $count = Product::where('group_id', $this->id)->count();
        if ($count > 0) return false;
        $tmp_count = TmpProduct::where('group_id', $this->id)->count();
        if ($tmp_count > 0) return false;
        $countAttributeGroup = AttributeGroup::where('group_id', $this->id)->count();
        if ($countAttributeGroup > 0) return false;
        return true;
    }

    public static function searchByFilter($filter) {
        $groups = Group::select([
            'id',
            'name',
            'sort_order',
            'status',
            'updated_at',
            'created_at',
            'created_by',
            'updated_by'
        ])->with(['employee_create', 'employee_update', 'group_attributes']);

        if (!empty($filter->name)) {
            $groups = $groups->where('name', 'like', '%'.$filter->name.'%');
        }

        if ($filter->status === 0 || $filter->status === '0' || !empty($filter->status)) {
            $groups = $groups->where('status', $filter->status);
        }

        if (empty($filter->get('order'))) {
            $groups = $groups->orderBy('created_at', 'DESC');
        }

        return $groups;
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->orderBy('name', 'ASC')
            ->get();
    }
}

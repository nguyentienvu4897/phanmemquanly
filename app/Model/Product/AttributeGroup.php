<?php

namespace App\Model\Product;

use App\BasePivot;

class AttributeGroup extends BasePivot
{
    protected $table = 'attribute_groups';

    protected $fillable = [
        'attribute_id', 'group_id', 'created_by', 'updated_by'
    ];
}

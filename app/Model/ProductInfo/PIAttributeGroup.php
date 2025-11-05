<?php

namespace App\Model\ProductInfo;

use App\BasePivot;

class PIAttributeGroup extends BasePivot
{
    protected $table = 'pi_attribute_groups';

    protected $fillable = [
        'attribute_id', 'group_id', 'created_by', 'updated_by'
    ];
}

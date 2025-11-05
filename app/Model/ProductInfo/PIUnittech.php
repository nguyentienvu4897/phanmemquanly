<?php

namespace App\Model\ProductInfo;

use App\Model\Product\AttributeProductInfo;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PIUnittech extends BaseModel
{
    protected $table = 'pi_unittech';

    public function canDelete()
    {
        $attributeProductInfo = AttributeProductInfo::query()->where('unittech_id', $this->id)->count();

        if($attributeProductInfo) return false;

        return true;
    }
}

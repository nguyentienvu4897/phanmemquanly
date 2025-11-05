<?php

namespace App\Model\ProductInfo;

use App\Model\Product\ProductInfoUnit;
use App\Model\Product\Unit;
use App\ProductInfo;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Product;
use App\Model\Product\TmpProduct;
use App\Model\Warehouse\ProductExportRequestDetail;

class PIUnit extends BaseModel
{
    protected $table = 'pi_units';

    public function canDelete() {
        $count = ProductInfoUnit::where('unit_id', $this->id)->count();
        if ($count > 0) return false;

        return true;
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }

    public function getcheckExistsAttribute() {
        if(Unit::query()->where('name', $this->name)
            ->exists()) return true;

        return false;
    }
}

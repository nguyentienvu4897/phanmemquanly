<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Product;
use App\ProductUnit;
use App\Model\Product\TmpProduct;
use App\Model\Warehouse\ProductExportRequestDetail;

class Unit extends BaseModel
{
    public function canDelete() {
        $count = ProductUnit::where('unit_id', $this->id)->count();
        if ($count > 0) return false;
        // $tmp_count = TmpProduct::where('unit_id', $this->id)->count();
        // if ($tmp_count > 0) return false;
        // if (ProductExportRequestDetail::where('unit_id', $this->id)->count() > 0) return false;
        return true;
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }
}

<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Product;
use App\Model\Product\TmpProduct;
use App\Model\Sale\QuotationProduct;

class Origin extends BaseModel
{
    public function canDelete() {
        $count = Product::where('origin_id', $this->id)->count();
        if ($count > 0) return false;
        $tmp_count = TmpProduct::where('origin_id', $this->id)->count();
        if ($tmp_count > 0) return false;
        $quotation_count = QuotationProduct::where('origin_id', $this->id)->count();
        if ($quotation_count > 0) return false;
        return true;
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }
}

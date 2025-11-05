<?php

namespace App\Model\ProductInfo;

use App\Model\Product\Origin;
use App\ProductInfo;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use App\Product;
use App\Model\Product\TmpProduct;
use App\Model\Sale\QuotationProduct;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PIOrigin extends BaseModel
{
    protected $table = 'pi_origins';

    public function canDelete() {
        $count = ProductInfo::where('origin_id', $this->id)->count();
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
        if(Origin::query()->where('name', $this->name)->exists()) return true;

        return false;
    }
}

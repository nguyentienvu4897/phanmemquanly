<?php

namespace App\Model\Product;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Auth;
use App\Product;
use App\Model\Product\TmpProduct;

class ProductModel extends BaseModel {
    public static function boot()
    {
        parent::boot();

        self::saving(function($model){
            $model->name = mb_strtoupper($model->name, "UTF-8");
        });
    }

    public function canDelete() {
        $count = Product::where('model_id', $this->id)->count();
        if ($count > 0) return false;
        $tmp_count = TmpProduct::where('model_id', $this->id)->count();
        if ($tmp_count > 0) return false;
        return true;
    }

    public static function getForSelect() {
        return self::where('status', 1)
            ->select(['id', 'name'])
            ->orderBy('name', 'ASC')
            ->get();
    }
}

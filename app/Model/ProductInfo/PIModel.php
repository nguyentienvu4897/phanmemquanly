<?php

namespace App\Model\ProductInfo;

use App\Model\Product\ProductModel;
use App\ProductInfo;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Auth;
use App\Product;
use App\Model\Product\TmpProduct;

class PIModel extends BaseModel {
    protected $table = 'pi_models';

    public static function boot()
    {
        parent::boot();

        self::saving(function($model){
            $model->name = mb_strtoupper($model->name, "UTF-8");
        });
    }

    public function canDelete() {
        $count = ProductInfo::where('model_id', $this->id)->count();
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
        if(ProductModel::query()->where('name', $this->name)
            ->exists()) return true;

        return false;
    }
}

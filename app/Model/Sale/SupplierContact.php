<?php

namespace App\Model\Sale;

use App\BaseModel;

class SupplierContact extends BaseModel
{
    public static function boot()
    {
        parent::boot();

        self::saving(function($model){
            $model->account_name = mb_strtoupper($model->account_name, "UTF-8");
            $model->bank_name = mb_strtoupper($model->bank_name, "UTF-8");
        });
    }

    public function bank_province() {
        return $this->belongsTo('App\Model\Common\Province','bank_province_id','id');
    }

}

<?php

namespace App\Model\Sale;

use App\BaseModel;

class CustomerDeputy extends BaseModel
{
    public static function boot()
    {
        parent::boot();

        self::saving(function($model){
            $model->name = mb_strtoupper($model->name, "UTF-8");
        });
    }
}

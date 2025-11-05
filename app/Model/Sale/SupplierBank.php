<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;
use Auth;

class SupplierBank extends Model {
    public static function boot()
    {
        parent::boot();
        self::saving(function($model){
            $model->account_name = mb_strtoupper($model->account_name, "UTF-8");
            $model->bank_name = mb_strtoupper($model->bank_name, "UTF-8");
        });
    }
}

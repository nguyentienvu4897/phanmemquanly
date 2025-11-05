<?php

namespace App\Model\Sale;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;

class CustomerGroup extends BaseModel
{
    public function customers() {
        return $this->belongsToMany('App\Model\Sale\Customer', 'App\Model\Sale\CustomerHasGroup', 'customer_group_id', 'customer_id');
    }

    public static function getForSelect() {
        return self::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
    }
}

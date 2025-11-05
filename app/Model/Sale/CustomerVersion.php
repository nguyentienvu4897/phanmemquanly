<?php

namespace App\Model\Sale;

use App\BaseModel;

class CustomerVersion extends BaseModel
{
    protected $fillable = ['time', 'customer_id', 'customer_data', 'created_by'];

    public function customer_histories()
    {
        return $this->hasMany('App\Model\Sale\CustomerHistory','customer_version_id','id');
    }
}

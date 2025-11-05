<?php

namespace App\Model\Sale;

use App\BaseModel;

class SupplierVersion extends BaseModel
{
    protected $fillable = ['supplier_id', 'data', 'created_by'];

    public function histories()
    {
        return $this->hasMany('App\Model\Sale\SupplierHistory','supplier_version_id','id');
    }
}

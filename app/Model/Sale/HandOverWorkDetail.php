<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Employee;
use App\Model\Common\Company;
use App\Product;
use App\Model\Common\Config;
use App\Model\Warehouse\ProductExportRequest;
use Auth;



class HandOverWorkDetail extends BaseModel
{

    protected $fillable = [
        'hand_over_work_id',
        'contractable_id',
        'contractable_type',
        'contractable_code',
        'objectable_id',
        'objectable_code',
        'objectable_type',
        'objectable_name',
        'type',
        'method',

    ];

    public function employees ()
    {
        return $this->hasMany(HandOverWorkDetailEmployee::class, 'hand_over_work_detail_id', 'id');
    }



}

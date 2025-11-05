<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Employee;
use App\Model\Accounting\AccountDetail;
use App\Model\Accounting\Cost;
use App\Model\Accounting\Work;
use App\Model\Product\Unit;
use App\Model\Sale\Customer;
use App\Product;
use GuzzleHttp\Psr7\UploadedFile;
use Tymon\JWTAuth\Claims\Custom;

class AssignOtherRequestDetail extends BaseModel
{

    protected $fillable = [
        'id',
        'assign_other_request_id',
        'cost_id',
        'cost_name',
        
        'need'
    ];


    public function cost () {
        return $this->belongsTo(Cost::class, 'cost_id', 'id');
    }


}

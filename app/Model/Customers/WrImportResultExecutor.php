<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Model\Sale\DeviceError;
use App\Product;


class WrImportResultExecutor extends BaseModel
{

    protected $fillable = [
        'wr_import_result_id',
        'employee_id',
        'employee_code',
        'employee_name',
        'rate_effort',
    ];


}

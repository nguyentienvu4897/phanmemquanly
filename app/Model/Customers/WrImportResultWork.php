<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Model\Sale\DeviceError;
use App\Product;


class WrImportResultWork extends BaseModel
{

    protected $fillable = [
        'wr_import_result_id',
        'work_name',
        'is_completed',
        'rate_effort',
        'note',
    ];


}

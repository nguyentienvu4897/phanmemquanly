<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Model\Sale\DeviceError;
use App\Product;


class WrImportResultService extends BaseModel
{

    protected $fillable = [
        'wr_import_result_id',
        'service_id',
        'service_name',
        'product_id',
        'serial',
        'serial_old',
        'price',
        'note',
        'attachment',
        'type',
    ];

    // type
    const BAO_HANH = 1;
    const SUA_CHUA = 2;


}

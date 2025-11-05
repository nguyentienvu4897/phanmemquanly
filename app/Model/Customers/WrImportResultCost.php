<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Model\Sale\DeviceError;
use App\Product;


class WrImportResultCost extends BaseModel
{

    protected $fillable = [
        'wr_import_result_id',
        'cost_id',
        'cost_name',
        'price',
        'attachment',
        'rate_effort',
        'type',
        'note',
        'is_completed'
    ];

    const CHI_PHI_KHAC = 1;
    const DICH_VU_DINH_KEM = 2;

}

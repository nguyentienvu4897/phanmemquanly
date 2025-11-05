<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Accounting\Cost;
use App\Product;

class DeviceErrorProduct extends BaseModel
{
    public function deviceError()
    {
        return $this->belongsTo(DeviceError::class, 'device_error_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}

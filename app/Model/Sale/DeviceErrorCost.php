<?php

namespace App\Model\Sale;

use App\BaseModel;
use App\Model\Accounting\Cost;
use App\Model\Product\Group;

class DeviceErrorCost extends BaseModel
{
    public function deviceError()
    {
        return $this->belongsTo(DeviceError::class, 'device_error_id');
    }

    public function cost()
    {
        return $this->belongsTo(Cost::class, 'cost_id');
    }
}

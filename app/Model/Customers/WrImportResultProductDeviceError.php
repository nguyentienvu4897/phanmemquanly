<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Model\Sale\DeviceError;

class WrImportResultProductDeviceError extends BaseModel
{
    protected $fillable = [
        'wr_import_result_id',
        'wr_import_result_product_id',
        'device_error_name',
        'device_error_id',
    ];

    public function device_error() {
        return $this->belongsTo(DeviceError::class, 'device_error_id', 'id');
    }
}

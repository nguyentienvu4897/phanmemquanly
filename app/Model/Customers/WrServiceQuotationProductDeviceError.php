<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Model\Sale\DeviceError;

class WrServiceQuotationProductDeviceError extends BaseModel
{
    protected $fillable = [
        'wr_service_quotation_id',
        'wr_service_quotation_product_id',
        'device_error_name',
        'device_error_id',
        'engineering_work',
        'sell_engineering_work',
    ];

    public function device_error () {
        return $this->belongsTo(DeviceError::class, 'device_error_id', 'id');
    }
}

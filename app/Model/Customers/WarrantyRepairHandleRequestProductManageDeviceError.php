<?php

namespace App\Model\Customers;

use Illuminate\Database\Eloquent\Model;
use App\Model\Sale\DeviceError;
use App\Model\Sale\DeviceErrorProduct;
use App\Product;

class WarrantyRepairHandleRequestProductManageDeviceError extends Model
{

    protected $fillable = [
        'warranty_repair_handle_request_product_id',
        'device_error_id',
        'warranty_repair_handle_request_id'
    ];


    public function device_error()
    {
        return $this->belongsTo(DeviceError::class);
    }
}

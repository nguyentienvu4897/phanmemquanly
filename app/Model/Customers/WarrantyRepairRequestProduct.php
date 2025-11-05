<?php

namespace App\Model\Customers;

use Illuminate\Database\Eloquent\Model;
use App\Model\Sale\DeviceError;
use App\Model\Sale\DeviceErrorProduct;

class WarrantyRepairRequestProduct extends Model
{
    public function product()
    {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

    protected $fillable = [
        'product_id',
        'warranty_repair_request_id',
        'product_name',
        'product_no_sale_name',
        'brand_id',
        'brand_name',
        'handover_acceptance_record_code',
        'model_id',
        'model_name',
        'product_type',
        'product_type_name',
        'request_description',
        'serial',
        'serial_id',
        'add_serial',
        'supplier_id',
        'supplier_name',
        'type',
        'attachment',
    ];

    public function getDeviceErrorsAttribute()
    {
        $deviceErrorIds = DeviceErrorProduct::where('product_id', $this->product_id)->pluck('device_error_id')->toArray();
        $deviceError = DeviceError::whereIn('id', $deviceErrorIds)->select('id', 'name')->get();
        return $deviceError;
    }
}

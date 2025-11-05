<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Model\Sale\DeviceError;
use App\Product;


class WrImportResultProduct extends BaseModel
{

    protected $fillable = [
        'wr_import_result_id',
        'product_id',
        'product_name',
        'product_no_sale_name',
        'product_code',
        'device_error_id',
        'device_error_name',
        'serial',
        'serial_id',
        'product_type',
        'type',
        'model_id',
        'model_name',
        'unit_id',
        'unit_name',
        'rate_effort',
        'benefit_rate',
        'is_completed',
        'note',
        'serial_old',
        'exportable_id',
        'exportable_code',
        'exportable_type',
    ];

    // type
    const BAO_HANH = 1;
    const BAO_DUONG_SUA_CHUA = 2;
    const LAP_DAT_BAN_GIAO = 3;

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function product_device_errors () {
        return $this->hasMany(WrImportResultProductDeviceError::class, 'wr_import_result_product_id', 'id');
    }


}

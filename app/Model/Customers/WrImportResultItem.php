<?php

namespace App\Model\Customers;

use App\BaseModel;
use App\Model\Sale\DeviceError;
use App\Product;


class WrImportResultItem extends BaseModel
{

    protected $fillable = [
        'wr_import_result_id',
        'product_id',
        'product_name',
        'product_code',
        'unit_id',
        'unit_name',
        'type',
        'model_id',
        'model_name',
        'qty',
        'delivery_qty',
    ];

    // type
    const BAO_HANH = 1;
    const BAO_DUONG_SUA_CHUA = 2;
    const BAN_THEM = 3;

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

}

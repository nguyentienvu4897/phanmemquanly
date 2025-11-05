<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class HandoverRecordProduct extends Model {
    protected $fillable = [
        'handover_record_id',
        'product_id',
        'product_name',
        'code',
        'brand_id',
        'brand_name',
        'model_id',
        'model_name',
        'unit_id',
        'unit_name',
        'qty'
    ];

    public function real_product() {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

}

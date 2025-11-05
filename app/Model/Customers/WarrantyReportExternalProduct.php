<?php

namespace App\Model\Customers;

use Illuminate\Database\Eloquent\Model;

class WarrantyReportExternalProduct extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'warranty_report_id',
        'warranty_work_product_id',
        'product_name',
        'price',
        'quantity',
        'total_amount',
        'vat_percent'
    ];
}

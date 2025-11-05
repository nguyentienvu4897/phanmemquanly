<?php

namespace App\Model\Customers;

use Illuminate\Database\Eloquent\Model;

class WarrantyReportDescription extends Model
{
    public $timestamps = false;
    protected $fillable = [
        'warranty_report_id',
        'warranty_work_product_id',
        'device_error_id',
        'device_error_group_id',
        'description',
        'description_problem',
        'cause_analysis',
        'how_to_fix',
        'result',
        'to_improve_and_prevent',
        'recommendation',
        'execution_time_start',
        'execution_time_end',
        'created_at',
        'updated_at',
    ];
}

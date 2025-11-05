<?php

namespace App\Model\Customers;

use Illuminate\Database\Eloquent\Model;

class WarrantyPaymentRequestDetail extends Model
{
    const STATUS_APPROVED = 1;
    const STATUS_REJECTED = 2;
    public $timestamps = false;
    protected $fillable = [
        'warranty_payment_request_id',
        'warranty_report_id',
        'status'
    ];
}

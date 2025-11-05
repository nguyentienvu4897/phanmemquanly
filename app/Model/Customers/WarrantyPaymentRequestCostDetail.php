<?php

namespace App\Model\Customers;

use Illuminate\Database\Eloquent\Model;

class WarrantyPaymentRequestCostDetail extends Model
{
    const STATUS_APPROVED = 1;
    const STATUS_REJECTED = 2;
    public $timestamps = false;
    protected $fillable = [
        'warranty_payment_request_id',
        'warranty_report_id',
        'name',
        'note',
        'quantity',
        'price',
        'vat_percent',
        'total_amount',
        'status'
    ];

    public function warranty_report()
    {
        return $this->belongsTo(WarrantyReport::class, 'warranty_report_id');
    }

    public function warranty_payment_request() {
        return $this->belongsTo(WarrantyPaymentRequest::class, 'warranty_payment_request');
    }
}

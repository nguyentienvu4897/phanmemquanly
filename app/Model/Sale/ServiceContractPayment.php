<?php

namespace App\Model\Sale;

use App\Model\Accounting\ServiceContractPaymentRequest;
use Illuminate\Database\Eloquent\Model;

class ServiceContractPayment extends Model
{
    public function payment_requests() {
        return $this->hasMany(ServiceContractPaymentRequest::class,'payment_id','id');
    }
}

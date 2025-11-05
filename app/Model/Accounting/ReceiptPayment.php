<?php

namespace App\Model\Accounting;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;

class ReceiptPayment extends BaseModel
{

    public function receipt () {
        return $this->belongsTo('App\Model\Accounting\Receipt', 'receipt_id','id');
    }

    public function payment () {
        return $this->belongsTo('App\Model\Sale\ContractProcessPayment', 'payment_id','id');
    }
}

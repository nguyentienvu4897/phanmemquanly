<?php

namespace App\Model\Sale;

use Illuminate\Database\Eloquent\Model;

class ContractProcessPayment extends Model
{
    protected $fillable = [
      'id', 'index', 'deadline', 'amount', 'percent', 'amount_percent', 'note', 'contract_id', 'created_by', 'updated_by'
    ];

    public function receipts () {
      return $this->hasMany('App\Model\Accounting\ReceiptPayment','payment_id','id');
    }

    public function payment_requests () {
      return $this->hasMany('App\Model\Accounting\PaymentRequest','payment_id','id');
    }
}

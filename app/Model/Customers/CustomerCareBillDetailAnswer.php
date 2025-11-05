<?php

namespace App\Model\Customers;

use App\BaseModel;
use Illuminate\Database\Eloquent\Model;

class CustomerCareBillDetailAnswer extends Model
{
    public function customerCareBillDetail() {
        return $this->belongsTo(CustomerCareBillDetail::class, 'customer_care_bill_detail_id');
    }



}

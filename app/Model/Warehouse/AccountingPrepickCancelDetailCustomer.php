<?php

namespace App\Model\Warehouse;

use App\Employee;
use App\Model\Sale\Customer;
use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Auth;
use DB;


class AccountingPrepickCancelDetailCustomer extends Model
{
    public function customer() {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}

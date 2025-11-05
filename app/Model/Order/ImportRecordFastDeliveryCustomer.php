<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class ImportRecordFastDeliveryCustomer extends Model
{
    public function products() {
        return $this->hasMany(ImportRecordFastDeliveryCustomerProduct::class, 'import_record_fast_delivery_customer_id', 'id');
    }
}

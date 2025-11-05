<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class ImportRecordFastDelivery extends Model
{
    public function customers() {
        return $this->hasMany(ImportRecordFastDeliveryCustomer::class, 'import_record_fast_delivery_id', 'id');
    }
}

<?php

namespace App\Model\Order;
use Illuminate\Database\Eloquent\Model;

class FastDelivery extends Model
{

    public function employee() {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }

    public function customers() {
        return $this->hasMany(FastDeliveryCustomer::class, 'fast_delivery_id', 'id');
    }
}

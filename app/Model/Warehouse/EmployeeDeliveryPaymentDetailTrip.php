<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class EmployeeDeliveryPaymentDetailTrip extends Model
{

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\EmployeeDeliveryPaymentDetail', 'parent_id', 'id');
    }

    public function trip () {
        return $this->belongsTo('App\Model\Warehouse\DeliveryTrip', 'delivery_trip_id','id');
    }

    public function delivery_trip () {
        return $this->belongsTo('App\Model\Warehouse\DeliveryTrip', 'delivery_trip_id', 'id');
    }

    public function activity_has_trip () {
        return $this->belongsTo('App\Model\Warehouse\ActivityHasDeliveryTrip', 'activity_has_delivery_trip_id', 'id');
    }
}

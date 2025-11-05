<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class DeliveryPaymentRequestDetail extends Model
{

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\DeliveryPaymentRequest', 'parent_id','id');
    }

    public function delivery_trip () {
        return $this->belongsTo('App\Model\Warehouse\DeliveryTrip', 'delivery_trip_id','id');
    }

    public function vehicle_owner() {
        return $this->belongsTo('App\Model\Sale\Supplier', 'vehicle_owner_id','id');
    }

    public function vehicle_company() {
        return $this->belongsTo('App\Model\Common\Company', 'vehicle_company_id','id');
    }

    public function employee() {
        return $this->belongsTo('App\Employee', 'employee_id','id');
    }
}

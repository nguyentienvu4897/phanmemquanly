<?php

namespace App\Model\Common;

use Illuminate\Database\Eloquent\Model;

class OtherDeliveryPaymentRequestDetail extends Model
{

    public function parent () {
        return $this->belongsTo('App\Model\Common\OtherDeliveryPaymentRequest', 'parent_id','id');
    }

    public function other_delivery_trip () {
        return $this->belongsTo('App\Model\Common\OtherDeliveryTrip', 'other_delivery_trip_id','id');
    }

    public function vehicle_owner() {
        return $this->belongsTo('App\Model\Sale\Supplier', 'vehicle_owner_id','id');
    }

    public function vehicle_company() {
        return $this->belongsTo('App\Model\Common\Company', 'vehicle_company_id','id');
    }
}

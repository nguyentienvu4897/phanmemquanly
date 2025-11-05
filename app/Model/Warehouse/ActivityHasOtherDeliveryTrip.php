<?php

namespace App\Model\Warehouse;

use App\Model\Common\OtherDeliveryTrip;
use Illuminate\Database\Eloquent\Model;

class ActivityHasOtherDeliveryTrip extends Model
{
    public function trip () {
        return $this->belongsTo(OtherDeliveryTrip::class, 'other_delivery_trip_id','id');
    }

    public function warehouse_export () {
        return $this->belongsTo('App\Model\Warehouse\WarehouseExport', 'warehouse_export_id','id');
    }

    public function warehouse_import () {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImport', 'warehouse_import_id','id');
    }

    public function vehicle_owner() {
        return $this->belongsTo('App\Model\Sale\Supplier', 'vehicle_owner_id','id');
    }

    public function vehicle_company() {
        return $this->belongsTo('App\Model\Common\Company', 'vehicle_company_id','id');
    }

    public function vehicle () {
        return $this->belongsTo('App\Model\Common\Vehicle', 'vehicle_id', 'id');
    }

    public function payer_company() {
        return $this->belongsTo('App\Model\Common\Company', 'payer_company_id','id');
    }


    public function employee()
    {
        return $this->belongsTo('App\Employee', 'employee_id', 'id');
    }

}

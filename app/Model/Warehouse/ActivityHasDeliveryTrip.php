<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class ActivityHasDeliveryTrip extends Model
{
    public function trip () {
        return $this->belongsTo('App\Model\Warehouse\DeliveryTrip', 'delivery_trip_id','id');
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
}

<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class TmpWarehouseImportLotDetail extends Model
{
    protected $cast = ['qty' => 'integer'];

    public function position () {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id', 'id');
    }

    public function parent() {
        return $this->belongsTo('App\Model\Warehouse\TmpWarehouseImportLot', 'parent_id','id');
    }

    public function employee() {
        return $this->belongsTo('App\Employee', 'employee_id','id');
    }

    public function trip() {
        return $this->belongsTo('App\Model\Warehouse\DeliveryTrip', 'delivery_trip_id','id');
    }
}

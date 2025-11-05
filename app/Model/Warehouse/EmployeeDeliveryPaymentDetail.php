<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class EmployeeDeliveryPaymentDetail extends Model
{

    public function trip_details () {
        return $this->hasMany('App\Model\Warehouse\EmployeeDeliveryPaymentDetailTrip', 'parent_id', 'id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\EmployeeDeliveryPayment', 'parent_id', 'id');
    }

    public function contract () {
        return $this->belongsTo('App\Contract', 'contract_id', 'id');
    }

    public function customer() {
        return $this->belongsTo('App\Model\Sale\Customer', 'customer_id', 'id');
    }

    public function warehouse_export() {
        return $this->belongsTo('App\Model\Warehouse\WarehouseExport', 'warehouse_export_id','id');
    }

    public function warehouse_import() {
        return $this->belongsTo('App\Model\Warehouse\WarehouseImport', 'warehouse_import_id','id');
    }

    public function getActivityAttribute() {
        return $this->warehouse_export ? $this->warehouse_export : $this->warehouse_import;
    }

    public function getPayerEmployeeAmountAttribute() {
        $sum = 0;
        foreach($this->trip_details as $d) {
            $sum += $d->approved_payer_employee_amount;
        }
        return $sum;
    }

    public function getPayerCompanyAmountAttribute() {
        $sum = 0;
        foreach($this->trip_details as $d) {
            $sum += $d->approved_payer_company_amount;
        }
        return $sum;
    }
}

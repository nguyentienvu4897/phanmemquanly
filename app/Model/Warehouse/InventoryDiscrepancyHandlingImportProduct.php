<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;
use App\BaseModel;
use Auth;
use \Carbon\Carbon;

class InventoryDiscrepancyHandlingImportProduct extends Model
{
    public function product()
    {
        return $this->belongsTo('App\Product', 'product_id', 'id');
    }

    public function supplier_request()
    {
        return $this->hasMany('App\Model\Warehouse\InventoryDiscrepancyHandlingImportProductPlan', 'inventory_discrepancy_handling_import_product_id', 'id')->where('type', 1)->where('process', 1);
    }

    public function insurance_request()
    {
        return $this->hasMany('App\Model\Warehouse\InventoryDiscrepancyHandlingImportProductPlan', 'inventory_discrepancy_handling_import_product_id', 'id')->where('type', 2)->where('process', 1);
    }

    public function insurance_process()
    {
        return $this->hasMany('App\Model\Warehouse\InventoryDiscrepancyHandlingImportProductPlan', 'inventory_discrepancy_handling_import_product_id', 'id')->where('type', 4)->where('process', 2);
    }

    public function supplier_process()
    {
        return $this->hasMany('App\Model\Warehouse\InventoryDiscrepancyHandlingImportProductPlan', 'inventory_discrepancy_handling_import_product_id', 'id')->where('type', 3)->where('process', 2);
    }
}

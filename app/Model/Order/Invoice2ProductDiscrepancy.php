<?php

namespace App\Model\Order;

use App\Model\Product\Unit;
use App\Model\Warehouse\InventoryDiscrepancyHandlingImportProductPlan;
use App\Product;
use Illuminate\Database\Eloquent\Model;

class Invoice2ProductDiscrepancy extends Model
{
    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function getAnnexAdditionJsonAttribute($value)
    {
        return $value ? json_decode($value) : null;
    }

    public function unit () {
        return $this->belongsTo(Unit::class, 'unit_id', 'id');
    }

    public function inventory_discrepancy_handling_import_product_plan () {
        return $this->belongsTo(InventoryDiscrepancyHandlingImportProductPlan::class, 'idhipp_id', 'id');
    }
}

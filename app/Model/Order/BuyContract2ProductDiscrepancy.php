<?php

namespace App\Model\Order;

use App\Model\Order\FirmWarrantyConfirms\FirmWarrantyConfirmProductItem;
use App\Model\Warehouse\InventoryDiscrepancyHandlingImport;
use App\Model\Warehouse\InventoryDiscrepancyHandlingImportProductPlan;
use App\Product;
use Illuminate\Database\Eloquent\Model;

class BuyContract2ProductDiscrepancy extends Model
{
    protected $table = 'buy_contract2_discrepancies';

    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function inventory_discrepancy_handling_import_product_plan () {
        return $this->belongsTo(InventoryDiscrepancyHandlingImportProductPlan::class, 'idhipp_id', 'id');
    }
    
    public function inventory_discrepancy_handling_import () {
        return $this->belongsTo(InventoryDiscrepancyHandlingImport::class, 'idhi_id', 'id');
    }
}

<?php

namespace App\Model\Warehouse;

use App\Model\Common\Company;
use App\Model\Product\Unit;
use Illuminate\Database\Eloquent\Model;

class PositionInventoryItemProductDetailResult extends Model
{
    public function unit() {
        return $this->belongsTo(Unit::class);
    }

    public function position_inventory_item_product() {
        return $this->belongsTo(PositionInventoryItemProduct::class, 'position_inventory_item_product_id', 'id');
    }

    public function position_inventory_item_product_company() {
        return $this->belongsTo(PositionInventoryItemProductCompany::class, 'position_inventory_item_product_company_id', 'id');
    }

    public function position_inventory_item_product_detail() {
        return $this->belongsTo(PositionInventoryItemProductDetail::class, 'position_inventory_item_product_detail_id', 'id');
    }

    public function position_inventory_item() {
        return $this->belongsTo(PositionInventoryItem::class, 'position_inventory_item_id', 'id');
    }

    public function position_inventory() {
        return $this->belongsTo(PositionInventory::class, 'position_inventory_id', 'id');
    }

}

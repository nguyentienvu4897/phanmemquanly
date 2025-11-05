<?php

namespace App\Model\Warehouse;

use App\Model\Common\Company;
use Illuminate\Database\Eloquent\Model;

class PositionInventoryItemProductCompany extends Model
{
    public function company() {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

    public function position_inventory_item_product() {
        return $this->belongsTo(PositionInventoryItemProduct::class, 'position_inventory_item_product_id', 'id');
    }

    public function details () {
        return $this->hasMany(PositionInventoryItemProductDetail::class, 'position_inventory_item_product_company_id', 'id');
    }
}

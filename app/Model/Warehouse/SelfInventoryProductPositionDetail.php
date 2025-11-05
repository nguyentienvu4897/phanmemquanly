<?php

namespace App\Model\Warehouse;

use App\Model\Common\Company;
use Illuminate\Database\Eloquent\Model;

class SelfInventoryProductPositionDetail extends Model
{
    public function lot () {
        return $this->belongsTo(WarehouseImportLot::class, 'import_lot_id', 'id');
    }

    public function parent () {
        return $this->belongsTo(SelfInventoryProductPosition::class, 'parent_id', 'id');
    }

    public function results () {
        return $this->hasMany(SelfInventoryProductPositionDetailResult::class, 'self_inventory_product_position_detail_id', 'id');
    }

    public function company () {
        return $this->belongsTo(Company::class, 'company_id', 'id');
    }

}

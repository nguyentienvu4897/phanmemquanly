<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class InventoryImportDetail extends Model
{

    public function position () {
        return $this->belongsTo('App\Model\Warehouse\Position', 'position_id','id');
    }

    public function parent () {
        return $this->belongsTo('App\Model\Warehouse\InventoryImport', 'parent_id', 'id');
    }

    public function self_inventory_result () {
        return $this->belongsTo(SelfInventoryProductPositionDetailResult::class, 'self_inventory_result_id', 'id');
    }

    public function acc_warehouses () {
        return $this->hasMany(InventoryImportDetailAccWarehouse::class, 'parent_id', 'id');
    }


}

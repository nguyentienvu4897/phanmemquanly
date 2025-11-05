<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class SelfInventoryOtherProduct extends Model
{

    public function positions () {
        return $this->hasMany(SelfInventoryOtherProductPosition::class, 'self_inventory_other_product_id', 'id');
    }

}

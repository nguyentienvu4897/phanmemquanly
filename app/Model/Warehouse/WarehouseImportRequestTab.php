<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class WarehouseImportRequestTab extends Model
{

    public function products()
    {
        return $this->hasMany(WarehouseImportRequestTabProduct::class, 'parent_id');
    }

    public function syncTabProducts($products) {
        foreach($products as $pro) {
            if ($pro['qty'] <= 0) continue;
            $p = new WarehouseImportRequestTabProduct();
            $p->parent_id = $this->id;
            $p->warehouse_import_request_id = $this->parent_id;
            $p->firm_contract_id = $this->firm_contract_id;
            $p->firm_contract_tab_id = $this->firm_contract_tab_id;
            $p->firm_contract_tab_combo_product_id = $pro['firm_contract_tab_combo_product_id'] ?? null;
            $p->product_id = $pro['product_id'];
            $p->unit_id = $pro['unit_id'];
            $p->qty = $pro['qty'];
            $p->save();
        }
    }
}

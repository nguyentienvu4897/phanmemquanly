<?php

namespace App\Model\Warehouse;

use Illuminate\Database\Eloquent\Model;

class WarehouseExportRequestTab extends Model
{

    public function products()
    {
        return $this->hasMany(WarehouseExportRequestTabProduct::class, 'parent_id');
    }

    public function syncTabProducts($products) {
        foreach($products as $pro) {
            $p = new WarehouseExportRequestTabProduct();
            $p->parent_id = $this->id;
            $p->warehouse_export_request_id = $this->parent_id;
            $p->firm_contract_id = $this->firm_contract_id;
            $p->firm_contract_tab_id = $this->firm_contract_tab_id;
            $p->firm_contract_tab_combo_product_id = $pro['firm_contract_tab_combo_product_id'] ?? null;
            $p->product_id = $pro['product_id'];
            $p->unit_id = $pro['unit_id'];
            $p->need_export = ($pro['need_export'] == 'true' && $pro['qty'] > 0) ? 1 : 0;
            $p->qty = $pro['qty'];
            $p->save();
        }
    }
}

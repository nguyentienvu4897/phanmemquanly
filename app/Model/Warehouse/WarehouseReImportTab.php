<?php

namespace App\Model\Warehouse;

use App\Model\Sale\Firm\Contract\FirmContractTab;
use Illuminate\Database\Eloquent\Model;

class WarehouseReImportTab extends Model
{
    protected $table = 'warehouse_reimport_tabs';

    public function firm_contract_tab() {
        return $this->belongsTo(FirmContractTab::class);
    }

    public function products()
    {
        return $this->hasMany(WarehouseReImportTabProduct::class, 'parent_id');
    }

    public function syncTabProducts($products) {
        foreach($products as $pro) {
            $p = new WarehouseReImportTabProduct();
            $p->parent_id = $this->id;
            $p->warehouse_reimport_id = $this->parent_id;
            $p->firm_contract_id = $this->firm_contract_id;
            $p->firm_contract_tab_id = $this->firm_contract_tab_id;
            $p->firm_contract_tab_combo_product_id = $pro['firm_contract_tab_combo_product_id'];
            $p->product_id = $pro['product_id'];
            $p->unit_id = $pro['unit_id'];
            $p->qty = $pro['qty'];
            $p->save();
        }
    }
}

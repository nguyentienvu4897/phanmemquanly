<?php

namespace App\Model\Warehouse;

use App\Model\Sale\Firm\Contract\FirmContractTab;
use Illuminate\Database\Eloquent\Model;

class ProductExportTab extends Model
{
    public function firm_contract_tab() {
        return $this->belongsTo(FirmContractTab::class);
    }

    public function products()
    {
        return $this->hasMany(ProductExportTabProduct::class, 'parent_id');
    }

    public function syncTabProducts($products) {
        foreach($products as $pro) {
            $p = new ProductExportTabProduct();
            $p->parent_id = $this->id;
            $p->product_export_id = $this->parent_id;
            $p->firm_contract_id = $this->firm_contract_id;
            $p->firm_contract_tab_id = $this->firm_contract_tab_id;
            $p->firm_contract_tab_combo_product_id = $pro['firm_contract_tab_combo_product_id'] ?? null;
            $p->product_id = $pro['product_id'];
            $p->unit_id = $pro['unit_id'];
            $p->qty = $pro['qty'];
            $p->request_qty = $pro['request_qty'] ?? $pro['qty'];
            $p->save();
        }
    }
}

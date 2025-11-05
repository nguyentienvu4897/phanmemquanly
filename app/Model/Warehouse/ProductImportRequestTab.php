<?php

namespace App\Model\Warehouse;

use App\Model\Sale\Firm\Contract\FirmContractTab;
use Illuminate\Database\Eloquent\Model;

class ProductImportRequestTab extends Model
{
    public function firm_contract_tab()
    {
        return $this->belongsTo(FirmContractTab::class, 'firm_contract_tab_id');
    }
    public function products()
    {
        return $this->hasMany(ProductImportRequestTabProduct::class, 'parent_id');
    }

    public function syncTabProducts($products) {
        foreach($products as $pro) {
            $p = new ProductImportRequestTabProduct();
            $p->parent_id = $this->id;
            $p->product_import_request_id = $this->parent_id;
            $p->firm_contract_id = $this->firm_contract_id;
            $p->firm_contract_tab_id = $this->firm_contract_tab_id;
            $p->firm_contract_tab_combo_product_id = $pro['firm_contract_tab_combo_product_id'] ?? null;
            $p->product_id = $pro['product_id'];
            $p->unit_id = $pro['unit_id'];
            $p->qty = $pro['qty'];
            $p->exported_qty = $pro['exported_qty'] ?? 0;
            $p->returned_qty = $pro['returned_qty'] ?? 0;
            $p->save();
        }
    }
}

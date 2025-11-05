<?php

namespace App\Model\Warehouse;

use App\Model\Sale\Firm\Contract\FirmContractTab;
use Illuminate\Database\Eloquent\Model;

class BorrowSellTab extends Model
{

    public function firm_contract_tab()
    {
        return $this->belongsTo(FirmContractTab::class, 'firm_contract_tab_id');
    }
    public function products()
    {
        return $this->hasMany(BorrowSellTabProduct::class, 'parent_id');
    }

    public function syncTabProducts($products) {
        foreach($products as $pro) {
            if (!isset($pro['details'])) {
                continue;
            }
            $p = new BorrowSellTabProduct();
            $p->parent_id = $this->id;
            $p->borrow_sell_id = $this->parent_id;
            $p->firm_contract_id = $this->firm_contract_id;
            $p->firm_contract_tab_id = $this->firm_contract_tab_id;
            $p->product_id = $pro['product_id'];
            $p->unit_id = $pro['unit_id'];
            $p->exported_qty = $pro['exported_qty'];
            $p->qty = $pro['qty'];
            $p->contract_qty  = $pro['contract_qty'] ?? 0;
            $p->save();
            $p->syncTabProductDetails($this, $pro['details']);
        }
    }
}

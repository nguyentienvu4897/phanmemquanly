<?php

namespace App\Model\Order;

use App\Product;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PurchaseInvoicePromotion extends Model
{
    public function product() {
        return $this->belongsTo(Product::class, 'product_id', 'id');
    }

    public function purchase_invoice () {
        return $this->belongsTo(PurchaseInvoice::class, 'purchase_invoice_id', 'id');
    }

    public function getContractingQty($ignore_contract_id = null) {
        $query = BuyContract2Promotion::query()->from('buy_contract2_promotions as bc2p')
        ->select([DB::raw('SUM(bc2p.qty) as qty')])
        ->leftJoin('buy_contract2 as bc2', 'bc2.id', '=', 'bc2p.buy_contract2_id')
        ->where('bc2p.pi_promotion_id', $this->id)
        ->where('bc2.status', 3);

        if ($ignore_contract_id) {
            $query->where('bc2.id', '!=', $ignore_contract_id);
        }

        $qty = $query->value('qty');

        return $qty ?? 0;
    }

}

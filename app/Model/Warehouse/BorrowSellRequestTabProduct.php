<?php

namespace App\Model\Warehouse;

use App\Product;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use DB;

class BorrowSellRequestTabProduct extends Model
{
    public function details()
    {
        return $this->hasMany(BorrowSellRequestTabProductDetail::class, 'parent_id');
    }

    public function syncTabProductDetails($parent, $details) {
        foreach($details as $detail) {
            $request_product = ProductExportRequestDetail::where('parent_id',
                $detail['product_export_request_id'])
                ->where('product_id', $this->product_id)
                ->firstOrFail();

            $p = new BorrowSellRequestTabProductDetail();
            $p->parent_id = $this->id;
            $p->borrow_sell_request_id = $parent->parent_id;
            $p->firm_contract_tab_id = $parent->firm_contract_tab_id;
            $p->product_export_request_id = $detail['product_export_request_id'];
            $p->product_export_request_detail_id = $request_product->id;
            $p->product_id = $this->product_id;
            $p->unit_id = $this->unit_id;
            $p->qty = $detail['qty'];
            $p->save();
        }
    }
}

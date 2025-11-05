<?php

use Illuminate\Database\Seeder;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellRequestProduct;
use App\Model\Warehouse\BorrowSellRequestProductDetail;

class BorrowSellRequestApprove extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::beginTransaction();
        try {
            $borrow_sells = BorrowSell::all();

            foreach($borrow_sells as $bs) {
                foreach($bs->products as $p) {
                    if ($bs->type == BorrowSell::HANG_THUONG) {
                        $request_product = BorrowSellRequestProduct::where('parent_id', $bs->borrow_sell_request_id)
                            ->where('contract_product_id', $p->contract_product_id)
                            ->firstOrFail();
                        $request_product->approved_qty = $p->qty;
                        $request_product->save();
                    } else {
                        $request_product = BorrowSellRequestProduct::where('parent_id', $bs->borrow_sell_request_id)
                            ->where('contract_promotion_id', $p->contract_promotion_id)
                            ->firstOrFail();
                        $request_product->approved_qty = $p->qty;
                        $request_product->save();
                    }
                    foreach($p->details as $d) {
                        $request_detail = BorrowSellRequestProductDetail::where('parent_id', $request_product->id)
                            ->where('product_export_request_detail_id', $d->product_export_request_detail_id)
                            ->firstOrFail();
                        $request_detail->approved_qty = $d->qty;
                        $request_detail->save();
                    }
                }
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

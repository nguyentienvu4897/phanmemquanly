<?php

use Illuminate\Database\Seeder;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\BorrowSellProduct;
use App\Model\Warehouse\BorrowSellRequest;
use App\Model\Warehouse\BorrowSellRequestProduct;

class BorrowPriceSeeder extends Seeder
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
            $requests = BorrowSellRequest::all();
            foreach($requests as $r) {
                foreach($r->products as $p) {
                    if ($p->contract_product_id) {
                        $p->price = $p->contract_product->adjusted_price;
                        $p->save();
                    }
                }
            }
            $objects = BorrowSell::all();
            foreach($objects as $o) {
                foreach($o->products as $p) {
                    if ($p->contract_product_id) {
                        $p->price = $p->contract_product->adjusted_price;
                        $p->save();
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

<?php

use Illuminate\Database\Seeder;
use App\Model\Order\OrderSummaryProduct2;

class FixOrderSummary2 extends Seeder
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
            $products = OrderSummaryProduct2::all();
			foreach ($products as $p) {
				$product_qty = 0;
				$product_reduction = 0;
				foreach ($p->details as $d) {
					$qty = 0;
					$reduction = 0;
					$adjusted_qty = 0;
					foreach ($d->customers as $c) {
						$qty += $c->qty;
						$reduction += $c->reduction;
						$adjusted_qty += $c->adjusted_qty;
					}
					$d->qty = $qty;
					$d->reduction = $reduction;
					$d->adjusted_qty = $adjusted_qty;
					$d->save();

					$product_qty += $d->qty;
					$product_reduction += $d->reduction;
				}
				$p->qty = $product_qty;
				$p->reduction = $product_reduction;
				$p->total_qty = $p->qty + $p->addition - $p->reduction;
				$p->save();
			}

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

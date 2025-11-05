<?php

use Illuminate\Database\Seeder;
use App\Model\Order\OrderRequestProductDetail;

class OrderSeeder extends Seeder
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
            $details = OrderRequestProductDetail::where('adjusted_qty', null)->get();
            foreach($details as $d) {
                $d->adjusted_qty = $d->qty;
                $d->save();
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

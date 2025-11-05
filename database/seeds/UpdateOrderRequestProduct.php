<?php

use App\Model\Order\RootOrderRequestProduct;
use App\Model\Order\RootOrderRequestProductDetail;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateOrderRequestProduct extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        RootOrderRequestProduct::query()->update([
            'request_qty' => DB::raw('qty')
        ]);

        RootOrderRequestProductDetail::query()->update([
            'request_qty' => DB::raw('qty')
        ]);
    }
}

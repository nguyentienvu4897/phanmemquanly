<?php

use Illuminate\Database\Seeder;
use App\Model\Order\ProductArrivedNotifyProductDetail;
use Illuminate\Support\Facades\DB;

class SynchProductArrivedNotifySeeder extends Seeder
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
            $product_arrived = ProductArrivedNotifyProductDetail::all();
            foreach ($product_arrived as $arrvived) {
                if ($arrvived->inland_order_request_id) continue;
                $inland_request_id = object_get($arrvived, 'inlandContractDetail.buyer_group.parent.id');
                // Find arrived
                $arr = ProductArrivedNotifyProductDetail::find($arrvived->id);
                $arr->inland_order_request_id = $inland_request_id;
                $arr->save();
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

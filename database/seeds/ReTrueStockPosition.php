<?php

use App\Model\Warehouse\StockPositionDetail;
use Illuminate\Database\Seeder;

class ReTrueStockPosition extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $same_records = [];
        $stock_position_details = StockPositionDetail::query()->get();

        foreach ($stock_position_details as $stock_position_item) {
            $key_unique = $stock_position_item->stock_position_id.'-'.$stock_position_item->product_id.'-'.$stock_position_item->position_id.'-'.$stock_position_item->import_lot_id;
            if (isset($same_records[$key_unique])) {
                $same_records[$key_unique][] = $stock_position_item->id;
            } else {
                $same_records[$key_unique] = [$stock_position_item->id];
            }
        }
        foreach ($same_records as $ids) {
            if (count($ids) > 1) {
                print_r($ids);
                // $stock_detail = null;
                // foreach ($ids as $key => $id) {
                //     if ($key == 0) {
                //         $stock_detail = StockPositionDetail::query()->find($id);
                //         continue;
                //     }

                //     $stock_need_delete = StockPositionDetail::query()->find($id);
                //     // cập nhật số lượng về 1 bản ghi
                //     $stock_detail->qty += $stock_need_delete->qty;
                //     $stock_detail->save();

                //     // xóa bản ghi thừa
                //     $stock_need_delete->delete();
                // }
            }
        }
        echo "\n done!";
    }
}

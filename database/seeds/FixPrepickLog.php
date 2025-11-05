<?php

use Illuminate\Database\Seeder;
use App\Model\Warehouse\PrepickLog;
use App\Model\Warehouse\WarehousePrepickRequestDetail;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\PrepickStockDetail;

class FixPrepickLog extends Seeder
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
            $logs = PrepickLog::where('prepick_stock_detail_id', null)->get();
            foreach($logs as $l) {
                $stock = Stock::where('product_id', $l->warehouse_prepick->product_id)
                    ->where('warehouse_id', $l->warehouse_prepick->parent->warehouse_id)
                    ->firstOrFail();
                $prepick_stock_detail = PrepickStockDetail::where('stock_id', $stock->id)
                    ->where('employee_id', $l->warehouse_prepick->parent->product_prepick_request->created_by)
                    ->where('customer_id', $l->warehouse_prepick->parent->customer_id)
                    ->where('expire_date', $l->warehouse_prepick->parent->expire_date)
                    ->firstOrFail();
                $l->prepick_stock_detail_id = $prepick_stock_detail->id;
                $l->save();
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

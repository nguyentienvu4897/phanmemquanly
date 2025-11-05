<?php

use Illuminate\Database\Seeder;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\PrepickStockDetail;
use App\Model\Warehouse\PrepickLog;
use App\Model\Warehouse\ProductExportDetail;

class FixPrepickDetailSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $count = 0;
        $update_count = 0;
        DB::beginTransaction();
        try {
            $export_details = ProductExportDetail::where('export_from_prepick', '>', 0)->orderBy('created_at', 'ASC')->get();
            foreach($export_details as $d) {
                $prepick_log = PrepickLog::where('product_export_detail_id', $d->id)->first();
                if (!$prepick_log) {
                    $count++;
                    $employee_id = $d->parent->product_export_request->created_by;
                    $stock = Stock::where('warehouse_id', $d->parent->warehouse_id)->where('product_id', $d->product_id)->first();
                    $prepick_stock_details = PrepickStockDetail::where('stock_id', $stock->id)
                        ->where('employee_id', $employee_id)
                        ->where('customer_id', $d->parent->customer_id)
                        ->where('qty', '>', 0)
                        ->orderBy('expire_date', 'ASC')
                        ->get();
                    if (count($prepick_stock_details)) $update_count++;
                    $tmp_qty = $d->export_from_prepick;
                    foreach($prepick_stock_details as $prepick) {
                        $prepick_log = new PrepickLog();
                        $prepick_log->prepick_stock_detail_id = $prepick->id;
                        $prepick_log->product_export_detail_id = $d->id;
                        $prepick_log->qty_before = $prepick->qty;
                        if ($prepick->qty > $tmp_qty) {
                            $prepick->qty -= $tmp_qty;
                            $prepick_log->change = -$tmp_qty;
                            $prepick->save();
                            $tmp_qty = 0;
                        } else {
                            $tmp_qty = $tmp_qty - $prepick->qty;
                            $prepick_log->change = -$prepick->qty;
                            $prepick->qty = 0;
                            $prepick->save();
                        }
                        $prepick_log->qty_after = $prepick->qty;
                        $prepick_log->save();
                        if ($tmp_qty == 0) break;
                    }
                }
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
        dd($count, $update_count);
    }
}

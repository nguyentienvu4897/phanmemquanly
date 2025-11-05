<?php

use App\Model\Warehouse\Stock;
use App\Model\Warehouse\StockLog;
use App\Model\Warehouse\StockOfCompany;
use App\Model\Warehouse\StockPosition;
use App\Model\Warehouse\StockPositionDetail;
use App\Model\Warehouse\StockPositionDetailLog;
use App\Model\Warehouse\StockPositionLog;
use App\Model\Warehouse\StockPositionOfCompany;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateStockDetailLogs extends Seeder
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
            DB::table('stock_position_detail_logs')->truncate();
            $stocks = StockPositionDetail::all();
            foreach($stocks as $s) {
                $stock_detail_log = new StockPositionDetailLog();
                $stock_detail_log->stock_position_detail_id = $s->id;
                $stock_detail_log->product_id = $s->product_id;
                $stock_detail_log->position_id = $s->position_id;
                $stock_detail_log->import_lot_id = $s->import_lot_id;
                $stock_detail_log->qty_after = $s->qty;
                $stock_detail_log->qty_before = $s->qty;
                $stock_detail_log->save();
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

<?php

use Illuminate\Database\Seeder;
use App\Model\Warehouse\WarehouseExportLot;
use App\Model\Warehouse\WarehouseExportLotDetail;
use App\Model\Warehouse\StockPositionLog;
use App\Model\Warehouse\StockPosition;
use App\Model\Warehouse\StockPositionDetail;
use App\Model\Warehouse\Stock;

class FixWarehouseTransfer extends Seeder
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
            $lots = WarehouseExportLot::where('export_unit_id', null)->get();
            foreach($lots as $l) {
                $stock = Stock::where('warehouse_id', $l->parent->warehouse_id)->where('product_id', $l->product_id)->firstOrFail();
                $l->export_unit_id = $l->unit_id;
                $l->export_unit_coefficient = $l->unit_coefficient;
                $l->export_unit_qty = $l->qty;
                $l->save();
                foreach($l->details as $d) {
                    $qty = $d->qty * $l->export_unit_coefficient;
                    $position = $d->position;
                    $stock_position = StockPosition::where('stock_id', $stock->id)
                        ->where('product_id', $l->product_id)
                        ->where('position_id', $d->position_id)
                        ->firstOrFail();

                    $stock_position_log = StockPositionLog::where('warehouse_export_lot_detail_id', $d->id)
                        ->where('stock_position_id', $stock_position->id)
                        ->firstOrFail();

                    $stock_position_detail = StockPositionDetail::where('stock_position_id', $stock_position->id)
                        ->where('product_id', $l->product_id)
                        ->where('position_id', $d->position_id)
                        ->where('import_lot_id', $d->import_lot_id)
                        ->firstOrFail();
                    if (-$stock_position_log->change != $qty) {
                        $diff = $qty + $stock_position_log->change;
                        $stock_position->qty -= $diff;
                        $stock_position->save();

                        if ($stock_position->qty < 0) dd($stock_position);

                        $stock_position_detail->qty -= $diff;
                        $stock_position_detail->save();

                        if ($stock_position_detail->qty < 0) dd($stock_position, $stock_position_log->id);

                        $logs = StockPositionLog::where('stock_position_id', $stock_position->id)
                            ->where('id', '>', $stock_position_log->id)
                            ->get();

                        $stock_position_log->change -= $diff;
                        $stock_position_log->qty_after -= $diff;
                        $stock_position_log->save();

                        foreach($logs as $log) {
                            $log->qty_before -= $diff;
                            $log->change -= $diff;
                            $log->qty_after -= $diff;
                            $log->save();
                        }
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

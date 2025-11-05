<?php

use App\Model\Warehouse\Stock;
use App\Model\Warehouse\StockLog;
use App\Model\Warehouse\StockOfCompany;
use App\Model\Warehouse\StockPosition;
use App\Model\Warehouse\StockPositionLog;
use App\Model\Warehouse\StockPositionOfCompany;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateStockQtyCompany extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        StockOfCompany::truncate();
        StockPositionOfCompany::truncate();

        $stock_logs = StockLog::query()
        ->from('stock_logs as sl')
        ->select(['sl.stock_id', 'sl.company_id', DB::raw('SUM(sl.change) as total_qty')])
        ->groupBy('sl.stock_id', 'sl.company_id')
        ->get();

        foreach ($stock_logs as $stock_log) {
            $stock_of_company = StockOfCompany::query()->where('company_id', $stock_log->company_id)
            ->where('stock_id', $stock_log->stock_id)
            ->first();
            $stock = Stock::query()->find($stock_log->stock_id);
            if (!$stock_of_company) {
                $stock_of_company = new StockOfCompany();
                $stock_of_company->stock_id = $stock_log->stock_id;
                $stock_of_company->product_id = $stock->product_id;
                $stock_of_company->company_id = $stock_log->company_id;
                $stock_of_company->qty = 0;
            }
            $stock_of_company->qty += $stock_log->total_qty;
            $stock_of_company->save();
        }

        $stock_position_logs = StockPositionLog::query()
        ->from('stock_position_logs as spl')
        ->select(['spl.stock_position_id', 'spl.company_id', DB::raw('SUM(spl.change) as total_qty')])
        ->groupBy('spl.stock_position_id', 'spl.company_id')
        ->get();

        foreach ($stock_position_logs as $stock_position_log) {
            $stock_position_company = StockPositionOfCompany::query()->where('stock_position_id', $stock_position_log->stock_position_id)
                ->where('company_id', $stock_position_log->company_id)
                ->first();
            $stock_position = StockPosition::query()->find($stock_position_log->stock_position_id);
            if (!$stock_position_company) {
                $stock_position_company = new StockPositionOfCompany();
                $stock_position_company->stock_position_id = $stock_position->id;
                $stock_position_company->position_id = $stock_position->position_id;
                $stock_position_company->product_id = $stock_position->product_id;
                $stock_position_company->company_id = $stock_position_log->company_id;
                $stock_position_company->qty = 0;
            }
            $stock_position_company->qty += $stock_position_log->total_qty;
            $stock_position_company->save();
        }
    }
}

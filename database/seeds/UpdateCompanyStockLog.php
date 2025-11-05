<?php

use App\Model\Warehouse\AccountingStockLog;
use App\Model\Warehouse\BeginningStock;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\StockLog;
use App\Model\Warehouse\WarehouseExportLot;
use App\Model\Warehouse\WarehouseImportLot;
use App\Model\Warehouse\WarehouseReExportLot;
use App\Model\Warehouse\WarehouseReImportLot;
use Illuminate\Database\Seeder;

class UpdateCompanyStockLog extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $stock_logs = StockLog::query()->with(['objectable'])->get();
        foreach ($stock_logs as $stock_log) {
            if ($stock_log->objectable_type == WarehouseImportLot::class || $stock_log->objectable_type == WarehouseExportLot::class
                || $stock_log->objectable_type == WarehouseReImportLot::class || $stock_log->objectable_type == WarehouseReExportLot::class) {
                $stock_log->company_id = $stock_log->objectable->parent->company_id;
            }
            if ($stock_log->objectable_type == BeginningStock::class) {
                $stock_log->company_id = $stock_log->objectable->company_id;
            }
            $stock_log->save();
        }

        $accounting_stock_logs = AccountingStockLog::query()->with(['accounting_stock.accounting_warehouse'])->get();
        foreach ($accounting_stock_logs as $accounting_stock_log) {
            $accounting_stock_log->company_id = $accounting_stock_log->accounting_stock->accounting_warehouse->company_id;
            $accounting_stock_log->save();
        }
    }
}

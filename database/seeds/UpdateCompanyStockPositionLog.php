<?php

use App\Model\Warehouse\BeginningStock;
use App\Model\Warehouse\PositionTransferDetail;
use App\Model\Warehouse\StockPositionLog;
use App\Model\Warehouse\WarehouseExportLotDetail;
use App\Model\Warehouse\WarehouseImportLotDetail;
use App\Model\Warehouse\WarehouseReExportLotDetail;
use App\Model\Warehouse\WarehouseReImportLotDetail;
use Illuminate\Database\Seeder;

class UpdateCompanyStockPositionLog extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $position_logs = StockPositionLog::query()->with(['objectable'])->get();
        foreach ($position_logs as $position_log) {
            if ($position_log->objectable_type == BeginningStock::class) {
                $position_log->company_id = $position_log->objectable->company_id;
            } else if ($position_log->objectable_type == WarehouseExportLotDetail::class) {
                $position_log->company_id = $position_log->objectable->parent->parent->company_id;
            } else if ($position_log->objectable_type == WarehouseImportLotDetail::class) {
                $position_log->company_id = $position_log->objectable->parent->parent->company_id;
            } else if ($position_log->objectable_type == PositionTransferDetail::class) {
                $position_log->company_id = $position_log->objectable->import_lot->company_id;
            } else if ($position_log->objectable_type == WarehouseReExportLotDetail::class) {
                $position_log->company_id = $position_log->objectable->import_lot->company_id;
            } else if ($position_log->objectable_type == WarehouseReImportLotDetail::class) {
                $position_log->company_id = $position_log->objectable->import_lot->company_id;
            }
            $position_log->save();
        }
    }
}

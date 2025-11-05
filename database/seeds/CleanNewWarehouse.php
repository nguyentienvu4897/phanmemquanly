<?php

use Illuminate\Database\Seeder;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\BeginningStock;
use App\Model\Warehouse\PrepickStock;
use App\Model\Warehouse\PrepickStockDetail;
use App\Model\Order\ProductAllocation;
use App\Model\Order\ProductAllocationDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportDetail;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductExportDetail;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\ProductImportRequestDetail;
use App\Model\Warehouse\ProductPrepickRequest;
use App\Model\Warehouse\ProductPrepickRequestDetail;
use App\Model\Warehouse\StockPosition;
use App\Model\Warehouse\StockPositionDetail;
use App\Model\Warehouse\TmpWarehouseImportLot;
use App\Model\Warehouse\TmpWarehouseImportLotDetail;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportLot;
use App\Model\Warehouse\WarehouseExportLotDetail;
use App\Model\Warehouse\WarehouseExportRequest;
use App\Model\Warehouse\WarehouseExportRequestDetail;
use App\Model\Warehouse\WarehouseImport;
use App\Model\Warehouse\WarehouseImportLot;
use App\Model\Warehouse\WarehouseImportLotDetail;
use App\Model\Warehouse\WarehouseImportRequest;
use App\Model\Warehouse\WarehouseImportRequestDetail;
use App\Model\Warehouse\WarehousePrepickRequest;
use App\Model\Warehouse\WarehousePrepickRequestDetail;
use App\Model\Warehouse\PrepickLog;
use App\Model\Warehouse\ImportCost;
use App\Model\Warehouse\StockLog;
use App\Model\Warehouse\StockPositionLog;
use App\Model\Warehouse\AccountingStockLog;
use App\Model\Warehouse\PositionTransfer;
use App\Model\Warehouse\PositionTransferDetail;
use App\Model\Order\InlandProductAllocationDetail;
use App\Model\Order\InlandProductAllocation;

class CleanNewWarehouse extends Seeder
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
            ImportCost::query()->delete();
            PrepickLog::query()->delete();
            StockLog::query()->delete();
            StockPositionLog::query()->delete();
            AccountingStockLog::query()->delete();
            PrepickStockDetail::query()->delete();

            PositionTransferDetail::query()->delete();
            PositionTransfer::query()->delete();

            WarehousePrepickRequestDetail::query()->delete();
            WarehousePrepickRequest::query()->delete();

            ProductPrepickRequestDetail::query()->delete();
            ProductPrepickRequest::query()->delete();

            ProductAllocationDetail::query()->delete();
            ProductAllocation::query()->delete();

            InlandProductAllocationDetail::query()->delete();
            InlandProductAllocation::query()->delete();

            ProductExportDetail::query()->delete();
            ProductExport::query()->delete();

            WarehouseExportLotDetail::query()->delete();
            WarehouseExportLot::query()->delete();
            WarehouseExport::query()->delete();

            WarehouseExportRequestDetail::query()->delete();
            WarehouseExportRequest::query()->delete();

            ProductExportRequestDetail::query()->delete();

            ProductImportDetail::query()->delete();
            ProductImport::query()->delete();

            StockPositionDetail::query()->delete();

            WarehouseImportLotDetail::query()->delete();
            WarehouseImportLot::query()->delete();
            TmpWarehouseImportLotDetail::query()->delete();
            TmpWarehouseImportLot::query()->delete();
            WarehouseImport::query()->delete();

            WarehouseImportRequestDetail::query()->delete();
            WarehouseImportRequest::query()->delete();

            ProductImportRequestDetail::query()->delete();
            ProductImportRequest::query()->delete();
            ProductExportRequest::query()->delete();

            StockPosition::query()->delete();
            Stock::query()->delete();
            BeginningStock::query()->delete();

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

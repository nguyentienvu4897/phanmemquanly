<?php

use Illuminate\Database\Seeder;
use App\Model\Warehouse\Stock;
use App\Model\Warehouse\PrepickStock;
use App\Model\Warehouse\PrepickStockDetail;
use App\Model\Order\ProductAllocation;
use App\Model\Order\ProductAllocationDetail;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductImport;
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

class CleanWarehouse extends Seeder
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
            WarehousePrepickRequestDetail::query()->delete();
            WarehousePrepickRequest::query()->delete();

            ProductPrepickRequestDetail::query()->delete();
            ProductPrepickRequest::query()->delete();

            // ProductAllocationDetail::query()->delete();
            // ProductAllocation::query()->delete();

            // ProductImport::query()->delete();

            StockPositionDetail::query()->delete();

            WarehouseImportLotDetail::query()->delete();
            WarehouseImportLot::query()->delete();
            // TmpWarehouseImportLotDetail::query()->delete();
            // TmpWarehouseImportLot::query()->delete();
            WarehouseImport::query()->delete();

            WarehouseImportRequestDetail::query()->delete();
            WarehouseImportRequest::query()->delete();

            ProductImportRequestDetail::query()->delete();
            ProductImportRequest::query()->delete();

            StockPosition::query()->delete();
            Stock::query()->delete();

            // WarehouseExportLotDetail::query()->delete();
            // WarehouseExportLot::query()->delete();
            // WarehouseExport::query()->delete();

            WarehouseExportRequestDetail::query()->delete();
            WarehouseExportRequest::query()->delete();

            ProductExportRequestDetail::query()->delete();
            ProductExportRequest::query()->delete();

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

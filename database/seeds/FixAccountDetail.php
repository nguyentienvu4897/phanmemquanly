<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportRequest;
use Illuminate\Database\Seeder;

class FixAccountDetail extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $account_details = AccountDetail::query()->whereNotNull('billable_id')->where('billable_type', ProductExport::class)
            ->where('invoiceable_type', ProductImport::class)
            ->get();
        foreach ($account_details as $account_detail) {
            $product_export_request = $account_detail->invoiceable->warehouse_import->warehouse_import_request->product_import_request->product_export_request ?? null;
            if ($product_export_request) {
                $warehouseExportRequest = WarehouseExportRequest::query()->where('product_export_request_id', $product_export_request->id)->first();
                $warehouseExport = WarehouseExport::query()->where('warehouse_export_request_id', $warehouseExportRequest->id)->latest()->first();
                $product_export = ProductExport::query()->where('warehouse_export_id', $warehouseExport->id)->first();
                $account_detail->billable_id = $product_export->id;
                $account_detail->save();
            }

        }

    }
}

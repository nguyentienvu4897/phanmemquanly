<?php

use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImportDetail;
use App\Model\Warehouse\WarehouseImport;
use App\Model\Warehouse\WarehouseImportRequest;
use Illuminate\Database\Seeder;

class UpdateInlandCostProductImport extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $product_import_details = ProductImportDetail::query()->where('inland_allocation', '>', 0)->get();
        foreach ($product_import_details as $product_import_detail) {
            $product_import_detail->inland_cost = $product_import_detail->inland_allocation / $product_import_detail->qty;
            $product_import_detail->save();
        }

        $product_export_requests = ProductExportRequest::query()->where('type', ProductExportRequest::XUAT_TRA_NCC)->get();
        foreach ($product_export_requests as $product_export_request) {
            $warehouse_import_request = WarehouseImportRequest::query()->where('product_import_request_id', $product_export_request->product_import_request_id)->first();
            $warehouse_import = WarehouseImport::query()->where('warehouse_import_request_id', $warehouse_import_request->id)->latest()->first();
            $product_import = ProductImport::query()->where('warehouse_import_id', $warehouse_import->id)->first();
            foreach($product_export_request->products as $product) {
                foreach($product_import->products as $p) {
                    if ($p->product_id == $product->product_id) {
                        $product->inland_cost = $p->inland_cost;
                        $product->save();
                    }
                }
            }
        }

    }
}

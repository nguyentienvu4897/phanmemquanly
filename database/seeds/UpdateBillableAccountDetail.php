<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Warehouse\BorrowSell;
use App\Model\Warehouse\ProductExport;
use App\Model\Warehouse\ProductImport;
use App\Model\Warehouse\ProductImport as ThisModel;
use App\Model\Warehouse\WarehouseExport;
use App\Model\Warehouse\WarehouseExportRequest;
use Illuminate\Database\Seeder;

class UpdateBillableAccountDetail extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $account_details = AccountDetail::query()->where('invoiceable_type', ProductImport::class)
            ->whereHasMorph('invoiceable', ProductImport::class ,function ($q) {
                 $q->whereIn('type', [ProductImport::BAN_TRA_LAI, ProductImport::NHAP_BAN_MUON_TRA_LAI]);
            })->get();
        foreach ($account_details as $account_detail) {
            $product_import = $account_detail->invoiceable;
            $billable_id = '';
            $billable_type = '';
            if ($product_import->type == ThisModel::BAN_TRA_LAI) {
                $product_export_request = $product_import->warehouse_import->warehouse_import_request->product_import_request->product_export_request ?? null;
                if ($product_export_request) {
                    $warehouseExportRequest = WarehouseExportRequest::query()->where('product_export_request_id', $product_export_request->id)->first();
                    $warehouseExport = WarehouseExport::query()->where('warehouse_export_request_id', $warehouseExportRequest->id)->latest()->first();
                    $product_export = ProductExport::query()->where('warehouse_export_id', $warehouseExport->id)->first();
                    $billable_id = $product_export->id;
                    $billable_type = ProductExport::class;
                }
            } else {
                $borrow_sell_request = $object->warehouse_import->warehouse_import_request->product_import_request->borrow_sell_request ?? null;
                if ($borrow_sell_request) {
                    $borrow_sell = BorrowSell::query()->where('borrow_sell_request_id', $borrow_sell_request->id)->first();
                    $billable_id = $borrow_sell->id;
                    $billable_type = BorrowSell::class;
                }
            }
            $account_detail->billable_id = $billable_id;
            $account_detail->billable_type = $billable_type;
            $account_detail->save();
        }
    }
}

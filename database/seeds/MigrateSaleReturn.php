<?php

use Illuminate\Database\Seeder;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\ProductImportRequestDetail;
use App\Model\Warehouse\BorrowSellProductDetail;
use App\Product;

class MigrateSaleReturn extends Seeder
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
            $count = 0;
            $exports = ProductExportRequest::whereIn('type', [ProductExportRequest::XUAT_HANG_THUONG, ProductExportRequest::XUAT_HANG_KM])->get();
            foreach($exports as $e) {
                if ($e->returned_qty > $e->exported_qty) {
                    $e->returned_qty = $e->returned_qty / $e->unit_coefficient;
                    $e->save();
                }
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

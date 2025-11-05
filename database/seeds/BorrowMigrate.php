<?php

use Illuminate\Database\Seeder;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Model\Warehouse\ProductImportRequest;
use App\Model\Warehouse\ProductImportRequestDetail;
use App\Model\Warehouse\BorrowSellProductDetail;
use App\Product;
use App\Model\Product\ProductUnit;

class BorrowMigrate extends Seeder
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
            $exports = ProductExportRequest::where('type', ProductExportRequest::XUAT_MUON)->get();
            foreach($exports as $e) {
                if ($e->borrow_status == ProductExportRequest::DA_TRA && !$e->checkReturnComplete()) {
                    $e->borrow_status = ProductExportRequest::DA_MUON;
                    $e->save();
                };
                // foreach($e->products as $p) {
                //     // if ($p->borrow_returned_qty > $p->base_exported_qty) dd($p->calculateReturnedByImport(), $p->calculateReturnedBySell(), $p->base_exported_qty);
                //     if ($p->calculateReturnedByImport() + $p->calculateReturnedBySell() != $p->borrow_returned_qty) {
                //         $p->borrow_returned_qty = $p->calculateReturnedByImport() + $p->calculateReturnedBySell();
                //     }
                //     if ($p->calculateReturnedBySell() != $p->returned_by_sell) {
                //         $p->returned_by_sell = $p->calculateReturnedBySell();
                //     }
                //     $p->save();
                // }

                // $not_finished = ProductExportRequestDetail::where('parent_id', $e->id)
                //     ->whereRaw('base_exported_qty > borrow_returned_qty')
                //     ->first();
                // if (!$not_finished) {
                //     $e->borrow_status = ProductExportRequest::DA_TRA;
                //     $e->save();
                // }
            }
            // dd($count);
            // $import_details = ProductImportRequestDetail::all();
            // foreach($import_details as $p) {
            //     $p->unit_coefficient = Product::getUnitCoefficient($p->product_id, $p->unit_id);
            //     $p->save();
            // }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

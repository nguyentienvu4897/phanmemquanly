<?php

use Illuminate\Database\Seeder;
use App\Model\Warehouse\BorrowSellRequestProduct;
use App\Model\Warehouse\BorrowSellProduct;
use App\Model\Warehouse\ProductExportRequest;
use App\Model\Warehouse\ProductExportRequestDetail;
use App\Product;

class BorrowFixSeeder extends Seeder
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
            $all = ProductExportRequest::where('type', ProductExportRequest::XUAT_MUON)
                ->where('borrow_status', ProductExportRequest::DA_MUON)->get();
            foreach($all as $i) {
                $borrowed = ProductExportRequestDetail::where('parent_id', $i->id)
                    ->whereRaw('base_exported_qty > borrow_returned_qty')
                    ->first();
                if (!$borrowed) {
                    $i->borrow_status = ProductExportRequest::DA_MUON;
                    $i->save();
                    $count++;
                }
            }
            dd($count);
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

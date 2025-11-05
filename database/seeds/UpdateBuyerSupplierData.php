<?php

use App\Model\Customers\SupplierConfigEmployee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateBuyerSupplierData extends Seeder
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
            $suppliers = \App\Model\Sale\Supplier::query()->whereNotNull('buyer_id')->get();

            foreach ($suppliers as $supplier) {
                $buyer = $supplier->buyer;
                SupplierConfigEmployee::query()->where(
                    [
                        'supplier_id' => $supplier->id,
                        'company_id' => $buyer->info->company->id,
                        'buyer_id' => $buyer->id
                    ]
                )->delete();

                $item = new SupplierConfigEmployee();
                $item->supplier_id = $supplier->id;
                $item->company_id = $buyer->info->company->id;
                $item->buyer_id = $buyer->id;
                $item->created_by = 13;
                $item->updated_by = 13;
                $item->save();

            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            dd($e->getMessage());
        }
    }
}

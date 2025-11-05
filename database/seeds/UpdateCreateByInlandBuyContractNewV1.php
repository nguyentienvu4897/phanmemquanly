<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use League\Flysystem\Exception;

class UpdateCreateByInlandBuyContractNewV1 extends Seeder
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
            $data = \App\Model\Order\InlandBuyContractNew::query()->where('type', 3)->get();
            foreach ($data as $item) {
                $inland_purchase_invoice = \App\Model\Order\InlandPurchaseInvoice::query()
                    ->where('id', $item->inland_purchase_invoice_new_id)
                    ->first();

                if($inland_purchase_invoice) {
                    $item->created_by = $inland_purchase_invoice->created_by;
                    $item->save();
                }

            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            dd($exception->getMessage());
        }
    }
}

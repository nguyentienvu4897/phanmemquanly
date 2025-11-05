<?php

use App\Model\Customers\WrImportResultProduct;
use App\Model\Customers\WrImportResultService;
use Illuminate\Database\Seeder;

class UpdateSerialWrImportResultService extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = WrImportResultService::query()->get();
        foreach ($data as $item) {
            $wr_import_result_product = WrImportResultProduct::query()->where('wr_import_result_id', $item->wr_import_result_id)
            ->where('product_id', $item->product_id)->where('serial', $item->serial)->first();
            if ($wr_import_result_product) {
                $item->serial_old = $wr_import_result_product->serial_old;
                $item->save();
            }

        }

    }
}

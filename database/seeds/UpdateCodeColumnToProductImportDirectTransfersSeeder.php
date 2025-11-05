<?php

use App\Model\Warehouse\ProductImportDirectTransfer;
use Illuminate\Database\Seeder;

class UpdateCodeColumnToProductImportDirectTransfersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $productImportDirectTransfers = ProductImportDirectTransfer::where('company_id', '!=', 1)->get();
        foreach ($productImportDirectTransfers as $productImportDirectTransfer) {
            $productImportDirectTransfer->code = $productImportDirectTransfer->employee_create->info->company->code."_CHNT_".generateCode(3, $productImportDirectTransfer->id);
            $productImportDirectTransfer->save();
        }
    }
}

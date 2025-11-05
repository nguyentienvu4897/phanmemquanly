<?php

use App\Model\Warehouse\OrderImportRequestProduct;
use App\Model\Warehouse\ProductImportRequestDetail;
use Illuminate\Database\Seeder;

class UpdateProductImportRequest extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        OrderImportRequestProduct::query()
            ->update([
                'val_customs_declaration' => 2
            ]);

        ProductImportRequestDetail::query()
            ->update([
                'val_customs_declaration' => 2
            ]);
    }
}

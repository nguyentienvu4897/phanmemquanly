<?php

use Illuminate\Database\Seeder;

class UpdateCustomerIdToWarehouseImportsTable extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = \App\Model\Warehouse\WarehouseImport::query()->with('parent_warehouse_import')
            ->whereNotNull('parent_warehouse_import_id')->get();

        foreach ($data as $item) {
            if($item->parent_warehouse_import->customer_id) {
                $item->customer_id = $item->parent_warehouse_import->customer_id;
                $item->save();
            }
        }
    }
}

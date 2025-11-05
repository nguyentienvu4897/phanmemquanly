<?php

use App\Model\Warehouse\ProductImportExportArrangeDelivery;
use App\Model\Warehouse\ProductImportExportArrangeDeliveryExecutor;
use App\Model\Warehouse\WarehouseImportExportArrangeDelivery;
use App\Model\Warehouse\WarehouseImportExportArrangeDeliveryExecutor;
use Illuminate\Database\Seeder;

class UpdateTypeColumnToWarehouseImportExportArrangeDeliveryExecutorsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $warehouses = WarehouseImportExportArrangeDeliveryExecutor::whereNull('type')->whereNull('type_name')->get();
        foreach ($warehouses as $item) {
            $arrange_delivery = WarehouseImportExportArrangeDelivery::findOrFail($item->warehouse_import_export_arrange_delivery_id);
            if ($arrange_delivery) {
                $item->type = $arrange_delivery->type;
                $item->type_name = $arrange_delivery->type_name;
                $item->save();
            }
        }

        // $products = ProductImportExportArrangeDeliveryExecutor::all();
        // foreach ($products as $item) {
        //     $arrange_delivery = ProductImportExportArrangeDelivery::findOrFail($item->product_import_export_arrange_delivery_id);
        //     if ($arrange_delivery) {
        //         $item->type = $arrange_delivery->type;
        //         $item->type_name = $arrange_delivery->type_name;
        //         $item->save();
        //     }
        // }
    }
}

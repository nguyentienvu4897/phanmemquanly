<?php

use App\Model\Customers\WarrantyRepairHandleRequestProduct;
use App\Model\Customers\WarrantyRepairHandleRequestProductManageDeviceError;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateWarrantyRepairHandleRequestProductSeeder extends Seeder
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
            // Get list warranty repair handle request products
            $warrranty_product = WarrantyRepairHandleRequestProduct::all();
            foreach ($warrranty_product as $w) {
                $warrranty_product_device_error = new WarrantyRepairHandleRequestProductManageDeviceError();
                $warrranty_product_device_error->warranty_repair_handle_request_product_id = $w->id;
                $warrranty_product_device_error->device_error_id = $w->device_error_id;
                $warrranty_product_device_error->warranty_repair_handle_request_id = $w->warranty_repair_handle_request_id;
                $warrranty_product_device_error->save();
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

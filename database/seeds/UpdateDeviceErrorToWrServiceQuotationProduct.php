<?php

use Illuminate\Database\Seeder;

class UpdateDeviceErrorToWrServiceQuotationProduct extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $wr_serivce_quotation_products = \App\Model\Customers\WrServiceQuotationProduct::query()->get();

        foreach ($wr_serivce_quotation_products as $wr_serivce_quotation_product) {
            if($wr_serivce_quotation_product->product_device_errors()->count() == 1) {
                $wr_serivce_quotation_product->device_error_id = $wr_serivce_quotation_product->product_device_errors[0]->device_error_id;
                $wr_serivce_quotation_product->save();
            }
        }

        $wr_import_result_products = \App\Model\Customers\WrImportResultProduct::query()->get();

        foreach ($wr_import_result_products as $wr_import_result_product) {
            if($wr_import_result_product->product_device_errors()->count() == 1) {
                $wr_import_result_product->device_error_id = $wr_import_result_product->product_device_errors[0]->device_error_id;
                $wr_import_result_product->save();
            }
        }

        $wr_assign_task_products = \App\Model\Customers\WrAssignTaskProduct::query()->get();

        foreach ($wr_assign_task_products as $assign_task_product) {
            if($assign_task_product->product_device_errors()->count() == 1) {
                $assign_task_product->device_error_id = $assign_task_product->product_device_errors[0]->device_error_id;
                $assign_task_product->save();
            }
        }

    }
}

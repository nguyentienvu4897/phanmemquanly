<?php

use App\Model\Customers\WrAssignTaskProduct;
use App\Model\Customers\WrAssignTaskProductDeviceError;
use App\Model\Customers\WrImportResultProduct;
use App\Model\Customers\WrImportResultProductDeviceError;
use App\Model\Customers\WrServiceContractProduct;
use App\Model\Customers\WrServiceContractProductDeviceError;
use App\Model\Customers\WrServiceContractProductItem;
use App\Model\Customers\WrServiceContractProductItemDeviceError;
use App\Model\Customers\WrServiceContractProductService;
use App\Model\Customers\WrServiceContractProductServiceDeviceError;
use App\Model\Customers\WrServiceQuotationProduct;
use App\Model\Customers\WrServiceQuotationProductDeviceError;
use App\Model\Customers\WrServiceQuotationProductItem;
use App\Model\Customers\WrServiceQuotationProductItemDeviceError;
use App\Model\Customers\WrServiceQuotationProductService;
use App\Model\Customers\WrServiceQuotationProductServiceDeviceError;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UpdateWrServiceQuotationDeviceErrorSeeder extends Seeder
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
            $wr_service_quotation_products = WrServiceQuotationProduct::where('device_error_id', '!=', 0)->get();
            foreach ($wr_service_quotation_products as $w) {
                $warrranty_product_device_error = new WrServiceQuotationProductDeviceError();
                $warrranty_product_device_error->wr_service_quotation_id = $w->wr_service_quotation_id;
                $warrranty_product_device_error->wr_service_quotation_product_id = $w->id;
                $warrranty_product_device_error->device_error_id = $w->device_error_id;
                $warrranty_product_device_error->device_error_name = $w->device_error_name;
                $warrranty_product_device_error->engineering_work = $w->engineering_work;
                $warrranty_product_device_error->sell_engineering_work = $w->sell_engineering_work;
                $warrranty_product_device_error->save();
            }
            $wr_service_quotation_products = WrServiceQuotationProductItem::whereRaw("id not in (Select wr_service_quotation_product_item_id from wr_service_quotation_product_item_device_errors)")
                ->get();
            foreach ($wr_service_quotation_products as $w) {
                $warrranty_product_device_error = new WrServiceQuotationProductItemDeviceError();
                $warrranty_product_device_error->wr_service_quotation_id = $w->wr_service_quotation_id;
                $warrranty_product_device_error->wr_service_quotation_product_id = $w->wr_service_quotation_product_id;
                $warrranty_product_device_error->wr_service_quotation_product_item_id = $w->id;
                $warrranty_product_device_error->device_error_id = $w->device_error_id;
                $warrranty_product_device_error->product_id = $w->product_id;
                $warrranty_product_device_error->unit_name = $w->unit_name;
                $warrranty_product_device_error->unit_id = $w->unit_id;
                $warrranty_product_device_error->price = $w->price;
                $warrranty_product_device_error->sell_price = $w->sell_price;
                $warrranty_product_device_error->product_name = $w->product_name;
                $warrranty_product_device_error->save();
            }

            $wr_service_quotation_products = WrServiceQuotationProductService::whereRaw("id not in (Select wr_service_quotation_product_service_id from wr_service_quotation_product_service_device_errors)")
                ->get();
            foreach ($wr_service_quotation_products as $w) {
                $warrranty_product_device_error = new WrServiceQuotationProductServiceDeviceError();
                $warrranty_product_device_error->wr_service_quotation_id = $w->wr_service_quotation_id;
                $warrranty_product_device_error->wr_service_quotation_product_id = $w->wr_service_quotation_product_id;
                $warrranty_product_device_error->wr_service_quotation_product_service_id = $w->id;
                $warrranty_product_device_error->device_error_id = $w->device_error_id;
                $warrranty_product_device_error->cost_id = $w->cost_id;
                $warrranty_product_device_error->price = $w->price;
                $warrranty_product_device_error->sell_price = $w->sell_price;
                $warrranty_product_device_error->cost_name = $w->cost_name;
                $warrranty_product_device_error->type = $w->type;
                $warrranty_product_device_error->save();
            }

            $wr_service_contract_products = WrServiceContractProduct::where('device_error_id', '!=', 0)->get();
            foreach ($wr_service_contract_products as $w) {
                $warrranty_product_device_error = new WrServiceContractProductDeviceError();
                $warrranty_product_device_error->wr_service_contract_id = $w->wr_service_contract_id;
                $warrranty_product_device_error->wr_service_contract_product_id = $w->id;
                $warrranty_product_device_error->device_error_id = $w->device_error_id;
                $warrranty_product_device_error->device_error_name = $w->device_error_name;
                $warrranty_product_device_error->engineering_work = $w->engineering_work;
                $warrranty_product_device_error->sell_engineering_work = $w->sell_engineering_work;
                $warrranty_product_device_error->save();
            }

            $wr_service_contract_products = WrServiceContractProductItem::whereRaw("id not in (Select wr_service_contract_product_item_id from wr_service_contract_product_item_device_errors)")
            ->get();
            foreach ($wr_service_contract_products as $w) {
                $warrranty_product_device_error = new WrServiceContractProductItemDeviceError();
                $warrranty_product_device_error->wr_service_contract_id = $w->wr_service_contract_id;
                $warrranty_product_device_error->wr_service_contract_product_id = $w->wr_service_contract_product_id;
                $warrranty_product_device_error->wr_service_contract_product_item_id = $w->id;
                $warrranty_product_device_error->device_error_id = $w->device_error_id;
                $warrranty_product_device_error->product_id = $w->product_id;
                $warrranty_product_device_error->unit_name = $w->unit_name;
                $warrranty_product_device_error->unit_id = $w->unit_id;
                $warrranty_product_device_error->price = $w->price;
                $warrranty_product_device_error->sell_price = $w->sell_price;
                $warrranty_product_device_error->product_name = $w->product_name;
                $warrranty_product_device_error->save();
            }

            $wr_service_contract_products = WrServiceContractProductService::whereRaw("id not in (Select wr_service_contract_product_service_id from wr_service_contract_product_service_device_errors)")
                ->get();
            foreach ($wr_service_contract_products as $w) {
                $warrranty_product_device_error = new WrServiceContractProductServiceDeviceError();
                $warrranty_product_device_error->wr_service_contract_id = $w->wr_service_contract_id;
                $warrranty_product_device_error->wr_service_contract_product_id = $w->wr_service_contract_product_id;
                $warrranty_product_device_error->wr_service_contract_product_service_id = $w->id;
                $warrranty_product_device_error->device_error_id = $w->device_error_id;
                $warrranty_product_device_error->cost_id = $w->cost_id;
                $warrranty_product_device_error->price = $w->price;
                $warrranty_product_device_error->sell_price = $w->sell_price;
                $warrranty_product_device_error->cost_name = $w->cost_name;
                $warrranty_product_device_error->type = $w->type;
                $warrranty_product_device_error->save();
            }

            $wr_assign_task_products = WrAssignTaskProduct::query()->get();
            foreach ($wr_assign_task_products as $w) {
                $warrranty_product_device_error = new WrAssignTaskProductDeviceError();
                $warrranty_product_device_error->wr_assign_task_id = $w->wr_assign_task_id;
                $warrranty_product_device_error->wr_assign_task_product_id = $w->id;
                $warrranty_product_device_error->device_error_id = $w->device_error_id;
                $warrranty_product_device_error->device_error_name = $w->device_error_name;
                $warrranty_product_device_error->save();
            }

            $wr_import_result_products = WrImportResultProduct::whereNotNull('device_error_id')->get();
            foreach ($wr_import_result_products as $w) {
                $warrranty_product_device_error = new WrImportResultProductDeviceError();
                $warrranty_product_device_error->wr_import_result_id = $w->wr_import_result_id;
                $warrranty_product_device_error->wr_import_result_product_id = $w->id;
                $warrranty_product_device_error->device_error_id = $w->device_error_id;
                $warrranty_product_device_error->device_error_name = $w->device_error_name;
                $warrranty_product_device_error->save();
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw new Exception($e->getMessage());
        }
    }
}

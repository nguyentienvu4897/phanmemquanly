<?php

use App\Model\Customers\WrAssignTaskExtendProductService;
use App\Model\Customers\WrServiceContractExtendProductService;
use Illuminate\Database\Seeder;

class UpdateQtyToWrAssignTaskExtendProductServices extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $wr_assign_task_extend_product_service = WrAssignTaskExtendProductService::where(['wr_assign_task_id'=>8, 'service_id'=>28])->first();
        $wr_assign_task_extend_product_service->qty = 1;
        $wr_assign_task_extend_product_service->save();
        $wr_service_contract_extend_product_service = WrServiceContractExtendProductService::where(['wr_service_contract_id'=>21, 'service_id'=>28])->first();
        $wr_service_contract_extend_product_service->assign_qty = 1;
        $wr_service_contract_extend_product_service->save();
    }
}

<?php

use App\Model\Customers\WrAccountingService;
use App\Model\Customers\WrAccountingServiceRequest;
use App\Model\Customers\WrServiceContract;
use Illuminate\Database\Seeder;

class UpdateIsCompletedToWrServiceContractCostsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $wr_acc_service_request_ids = WrAccountingService::where('status', WrAccountingService::DA_HACH_TOAN)->whereNotNull('wr_accounting_service_request_id')->pluck('wr_accounting_service_request_id')->toArray();
        $wr_acc_service_requests = WrAccountingServiceRequest::query()->whereIn('id', $wr_acc_service_request_ids)->get();
        foreach ($wr_acc_service_requests as $item) {
            $wr_service_contract = $item->wr_service_contract;
            $wr_service_contract_costs = $wr_service_contract->costs;
            foreach ($wr_service_contract_costs as $cost) {
                if ($wr_service_contract->type == WrServiceContract::HOP_DONG) {
                    $cost->is_repair_completed = 1;
                }
                if ($wr_service_contract->type == WrServiceContract::BAO_HANH) {
                    $cost->is_warranty_completed = 1;
                }
                $cost->save();
            }
        }
    }
}

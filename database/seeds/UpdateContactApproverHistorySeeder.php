<?php

use App\Model\Customers\WrServiceContract;
use App\Model\Sale\ContractApproveHistory;
use App\Services\Sale\ContractApproveHistoryService;
use Illuminate\Database\Seeder;

class UpdateContactApproverHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $wr_service_contracts = WrServiceContract::where('status', WrServiceContract::CO_HIEU_LUC)->get();
        foreach ($wr_service_contracts as $key => $wr) {
            $contract = new ContractApproveHistory();
            $contract->contractable_id = $wr->id;
            $contract->contractable_type = WrServiceContract::class;
            $contract->note = $wr->id;
            $contract->note = $wr->comment;
            $contract->type = ContractApproveHistory::DUYET;
            $contract->created_by = $wr->approver_id;
            $contract->created_at = $wr->approved_time;

            $contract->save();
        }
    }
}

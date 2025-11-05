<?php

use App\Model\Customers\WrServiceContract;
use App\Model\Sale\Firm\Contract\FirmContract;
use Illuminate\Database\Seeder;

class UpdateColumnHasInvoiceToWrServiceContractsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $wr_contracts = WrServiceContract::where('type', WrServiceContract::HOP_DONG)->get();
        foreach ($wr_contracts as $wr) {
            if ($wr->status != 1 && $wr->has_invoice == null) {
                $wr->has_invoice = 1;
                $wr->save();
            }
        }

        $firm_contract_annexes = FirmContract::where('type', FirmContract::DON_HANG_NGUYEN_TAC)->get();
        foreach ($firm_contract_annexes as $contract) {
            if ($contract->has_invoice == null) {
                $contract->has_invoice = 1;
                $contract->save();
            }
        }
    }
}

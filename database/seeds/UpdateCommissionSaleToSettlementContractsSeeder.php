<?php

use App\Model\Customers\WrSettlement\WrSettlementContractDetail;
use App\Model\Sale\Firm\Settlement\FirmSettlementContractDetail;
use App\Model\Sale\SettlementContract;
use Illuminate\Database\Seeder;

class UpdateCommissionSaleToSettlementContractsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $firm_settlement_contract_details = FirmSettlementContractDetail::where('type', 2)->whereNotNull('settlement_contract_id')->get();
        foreach ($firm_settlement_contract_details as $item) {
            $settlement_contract = SettlementContract::findOrFail($item->settlement_contract_id);
            $settlement_contract->commission_sale = $item->commission_sale;
            $settlement_contract->save();
        }

        $wr_settlement_contract_details = WrSettlementContractDetail::where('type', 2)->whereNotNull('settlement_contract_id')->get();
        foreach ($wr_settlement_contract_details as $item) {
            $settlement_contract = SettlementContract::findOrFail($item->settlement_contract_id);
            $settlement_contract->commission_sale = $item->commission_sale;
            $settlement_contract->save();
        }
    }
}

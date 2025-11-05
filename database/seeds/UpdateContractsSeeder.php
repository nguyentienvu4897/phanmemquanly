<?php

use App\Contract;
use App\Model\Accounting\AccountDetail;
use App\Model\IncomeExpenditure\BillPaymentAuthorization;
use App\Model\Sale\ServiceContract;
use App\Model\Sale\SettlementContract;
use App\Model\Sale\SettlementContractDetail;
use Illuminate\Database\Seeder;

class UpdateContractsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $settlement_contracts = SettlementContract::query()
            ->with('contractable')
            ->where('status', SettlementContract::DA_DUYET)
            ->whereHasMorph('contractable', [Contract::class, ServiceContract::class], function ($sql) {
                $sql->whereHas('decrease_annexes');
            })
            ->get();

        foreach ($settlement_contracts as $settlement_contract) {
            $settlement_contract->employees()->delete();
            $settlement_contract->departments()->delete();
            SettlementContractDetail::query()->where('settlement_contract_id', $settlement_contract->id)->delete();
            AccountDetail::query()->where([
                'invoiceable_type' => SettlementContract::class,
                'invoiceable_id' => $settlement_contract->id
            ])->delete();
            $settlement_contract->status = SettlementContract::DOI_KT_DUYET;
            $settlement_contract->save();

            $contractable = $settlement_contract->contractable;
            $contractable->status = 6;
            $contractable->save();
            var_dump($settlement_contract->id);
        }
    }
}

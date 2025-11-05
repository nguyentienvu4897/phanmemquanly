<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Sale\Firm\Contract\FirmContract;
use App\Model\Warehouse\DeliveryTripAccounting;
use Illuminate\Database\Seeder;

class UpdateDeliveryTripAccountingContractable extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Illuminate\Support\Facades\DB::beginTransaction();
        try{
            $firm_contract_roots = FirmContract::query()->with(['all_annexes'])
                ->where(['type' => 1])
                ->where('status', 3)
                ->whereHas('all_annexes')
                ->whereNull('parent_contract_id')->get();

            foreach ($firm_contract_roots as $firm_contract) {
                foreach ($firm_contract->all_annexes as $all_annex) {
                    $account_details = AccountDetail::query()
                        ->where(['contractable_id' => $all_annex->id, 'contractable_type' => FirmContract::class, 'invoiceable_type' => DeliveryTripAccounting::class])
                        ->get();

                    if($account_details->count()) {
                        foreach ($account_details as $ad) {
                            $ad->contractable_id = $firm_contract->id;
                            $ad->save();
                        }
                    }
                }
            }

            $wr_contract_roots = \App\Model\Customers\WrServiceContract::query()->with(['all_annexes'])
                ->where(['type' => 1])
                ->where('status', 3)
                ->whereHas('all_annexes')
                ->whereNull('parent_id')->get();

            foreach ($wr_contract_roots as $wr_contract) {
                foreach ($wr_contract->all_annexes as $all_annex) {
                    $account_details = AccountDetail::query()
                        ->where(['contractable_id' => $all_annex->id, 'contractable_type' => \App\Model\Customers\WrServiceContract::class, 'invoiceable_type' => DeliveryTripAccounting::class])
                        ->get();

                    if($account_details->count()) {
                        foreach ($account_details as $ad) {
                            $ad->contractable_id = $wr_contract->id;
                            $ad->save();
                        }
                    }
                }
            }

            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
        }

    }
}

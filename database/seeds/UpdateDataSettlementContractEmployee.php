<?php

use Illuminate\Database\Seeder;

class UpdateDataSettlementContractEmployee extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $settlement_contracts = \App\Model\Sale\SettlementContract::query()->whereHasMorph('contractable', [\App\Model\Sale\Firm\Contract\FirmContract::class],
                function ($sql) {
                    $sql->where('type', \App\Model\Sale\Firm\Contract\FirmContract::DON_HANG_NGUYEN_TAC);
                })->get();

            foreach ($settlement_contracts as $settlement_contract) {
                foreach ($settlement_contract->departments as $department) {
                    $department->contractable_id = $settlement_contract->contractable_id;
                    $department->contractable_type = $settlement_contract->contractable_type;

                    $department->save();
                }

                foreach ($settlement_contract->employees as $employee) {
                    $employee->contractable_id = $settlement_contract->contractable_id;
                    $employee->contractable_type = $settlement_contract->contractable_type;

                    $employee->save();
                }
            }
            \Illuminate\Support\Facades\DB::commit();
        }catch (Exception $exception) {
            \Illuminate\Support\Facades\DB::rollBack();
            dd($exception);
        }
    }
}

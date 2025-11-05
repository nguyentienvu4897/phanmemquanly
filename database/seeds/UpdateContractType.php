<?php

use Illuminate\Database\Seeder;

class UpdateContractType extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Model\IncomeExpenditure\BillPaymentRequestDetail::query()->update([
           'contractable_type' => \App\Contract::class
        ]);
        \App\Model\IncomeExpenditure\BillPaymentDetail::query()->update([
           'contractable_type' => \App\Contract::class
        ]);
        \App\Model\IncomeExpenditure\BillPaymentAuthorizationDetail::query()->update([
           'contractable_type' => \App\Contract::class
        ]);
    }
}

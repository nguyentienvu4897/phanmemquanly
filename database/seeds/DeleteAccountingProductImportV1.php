<?php

use Illuminate\Database\Seeder;

class DeleteAccountingProductImportV1 extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
         \App\Model\Accounting\AccountDetail::query()->where('contractable_type', \App\Model\Order\InlandBuyContract::class)->delete();

        \App\Model\Accounting\AccountDetail::query()->where('contractable_type', \App\Model\Order\InlandBuyContractNew::class)->delete();

        \App\Model\Accounting\AccountDetail::query()->where('contractable_type', \App\Model\Order\BuyContract2::class)->delete();
    }
}

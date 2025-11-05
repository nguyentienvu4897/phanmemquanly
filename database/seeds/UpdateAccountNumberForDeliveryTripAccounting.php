<?php

use App\Model\Accounting\AccountDetail;
use App\Model\Warehouse\DeliveryTripAccounting;
use Illuminate\Database\Seeder;

class UpdateAccountNumberForDeliveryTripAccounting extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // ht chuyến xe
        $items = AccountDetail::query()->where([
            'identify_number' => 3351,
            'invoiceable_type' => DeliveryTripAccounting::class,
            'contractable_id' => null
        ])->get();

        $account = \App\Model\Accounting\Account::query()->where('identify_number', 33481)->first();

        foreach ($items as $item) {
            $item->account_id = $account->id;
            $item->identify_number = 33481;

            $item->save();
        }

        // ht chuyến xe
        $items_ = AccountDetail::query()->where([
            'identify_number' => 3351,
            'invoiceable_type' => \App\Model\Warehouse\OtherDeliveryTripAccounting::class,
            'contractable_id' => null
        ])->get();

        foreach ($items_ as $item_) {
            $item_->account_id = $account->id;
            $item_->identify_number = 33481;

            $item_->save();
        }

    }
}

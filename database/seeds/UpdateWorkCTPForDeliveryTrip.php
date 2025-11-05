<?php

use Illuminate\Database\Seeder;

class UpdateWorkCTPForDeliveryTrip extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $accountDetails = \App\Model\Accounting\AccountDetail::query()->where(['invoiceable_type' => \App\Model\Warehouse\OtherDeliveryTripAccounting::class, 'group' => 2])->get();

        foreach ($accountDetails as $accountDetail) {
            if($accountDetail->work_id == 0 && $accountDetail->type == 2) {
                $accountDetail->work_id = 25;
                $accountDetail->save();
            }
        }


        $accountDetails = \App\Model\Accounting\AccountDetail::query()->where(['invoiceable_type' => \App\Model\Warehouse\DeliveryTripAccounting::class, 'group' => 2])->get();

        foreach ($accountDetails as $accountDetail) {
            if($accountDetail->work_id == 0 && $accountDetail->type == 2) {
                $accountDetail->work_id = 25;
                $accountDetail->save();
            }
        }
    }
}

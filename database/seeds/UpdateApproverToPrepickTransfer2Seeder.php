<?php

use App\Model\Warehouse\PrepickTransfer2;
use Illuminate\Database\Seeder;

class UpdateApproverToPrepickTransfer2Seeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $prepick_transfer_2s = PrepickTransfer2::where('status', PrepickTransfer2::DA_DUYET)->where('approver_id', null)->get();
        foreach ($prepick_transfer_2s as $prepick_transfer_2) {
            $prepick_transfer_2->approver_id = $prepick_transfer_2->updated_by;
            $prepick_transfer_2->approved_time = $prepick_transfer_2->updated_at;
            $prepick_transfer_2->save();
        }
    }
}

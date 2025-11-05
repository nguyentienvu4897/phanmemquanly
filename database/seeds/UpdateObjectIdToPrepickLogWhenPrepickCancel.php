<?php

use App\Model\Warehouse\PrepickCancelDetail;
use App\Model\Warehouse\PrepickLog;
use Illuminate\Database\Seeder;

class UpdateObjectIdToPrepickLogWhenPrepickCancel extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $prepick_logs = PrepickLog::where('objectable_type', 'App\Model\Warehouse\PrepickCancel')->with('prepick_detail')->get();
        foreach ($prepick_logs as $key => $pre) {
            $prepick_cancel_detail = PrepickCancelDetail::findOrFail($pre->objectable_id);
            $pre->objectable_id = $prepick_cancel_detail->parent_id;
            $pre->save();
        }
    }
}
